<?php

namespace Tests\Feature;

use App\Http\Controllers\SaaS\StripeWebhookController;
use App\Models\Permission;
use App\Models\Plan;
use App\Models\Role;
use App\Models\SaasPayment;
use App\Models\Salon;
use App\Models\Subscription;
use App\Models\SuperAdminAuditLog;
use App\Models\User;
use App\Services\DatabaseFailoverService;
use App\Services\PaymentGateway\StripeService;
use App\Services\PermissionService;
use App\Services\SalonRoleSeederService;
use App\Services\SettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SaasSecurityRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (PermissionService::getFlatPermissions() as $permName) {
            Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    protected function createSuperAdmin(): User
    {
        $role = Role::withoutGlobalScopes()->firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
            'salon_id' => null,
        ]);

        $user = User::factory()->create([
            'salon_id' => null,
            'email_verified_at' => now(),
            'status' => 'active',
        ]);
        $user->assignRole($role);

        return $user;
    }

    protected function createSalonWithAdmin(Plan $plan, bool $activeSub = true): array
    {
        $salon = Salon::create([
            'name' => 'Test Salon ' . uniqid(),
            'slug' => 'test-salon-' . uniqid(),
            'email' => 'salon-' . uniqid() . '@test.local',
            'phone' => '12345' . rand(10000, 99999),
            'business_type' => 'both',
            'is_active' => true,
            'subscription_status' => $activeSub ? 'active' : 'pending',
            'timezone' => 'UTC',
            'currency' => 'USD',
        ]);

        SalonRoleSeederService::seedDefaultRoles($salon->id, $plan);

        $owner = User::factory()->create([
            'salon_id' => $salon->id,
            'email_verified_at' => now(),
            'status' => 'active',
        ]);
        $salon->update(['owner_id' => $owner->id]);

        $adminRole = Role::withoutGlobalScopes()
            ->where('name', 'salon_admin')
            ->where('salon_id', $salon->id)
            ->firstOrFail();
        $owner->assignRole($adminRole);

        $sub = Subscription::create([
            'salon_id' => $salon->id,
            'plan_id' => $plan->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
            'status' => $activeSub ? 'active' : 'pending',
        ]);
        $salon->update(['subscription_id' => $sub->id]);

        return [$salon, $owner, $sub];
    }

    public function test_stripe_confirm_payment_rejects_mismatched_metadata_underpayment_and_replay(): void
    {
        $basicPlan = Plan::create([
            'name' => 'Basic',
            'slug' => 'basic-' . uniqid(),
            'business_type' => 'both',
            'price' => 20.00,
            'duration_in_days' => 30,
            'features' => ['Booking System'],
            'is_active' => true,
        ]);

        $enterprisePlan = Plan::create([
            'name' => 'Enterprise',
            'slug' => 'enterprise-' . uniqid(),
            'business_type' => 'both',
            'price' => 299.00,
            'duration_in_days' => 30,
            'features' => ['Booking System', 'POS System'],
            'is_active' => true,
        ]);

        [$salonA, $ownerA] = $this->createSalonWithAdmin($basicPlan);
        [$salonB] = $this->createSalonWithAdmin($basicPlan);

        // 1. Metadata belongs to a different salon -> 403
        $mock = $this->mock(StripeService::class);
        $mock->shouldReceive('confirmPayment')
            ->once()
            ->with('pi_other_salon')
            ->andReturn([
                'id' => 'pi_other_salon',
                'status' => 'succeeded',
                'amount_received' => 299.00,
                'currency' => 'usd',
                'metadata' => ['salon_id' => (string) $salonB->id, 'plan_id' => (string) $enterprisePlan->id],
            ]);

        $this->actingAs($ownerA)
            ->postJson(route('admin.saas.payment.confirm', ['salon_slug' => $salonA->slug]), [
                'payment_intent_id' => 'pi_other_salon',
                'plan_id' => $enterprisePlan->id,
            ])
            ->assertStatus(403);

        // 2. Underpayment ($20 paid for $299 plan) -> 422
        $mock->shouldReceive('confirmPayment')
            ->once()
            ->with('pi_underpaid')
            ->andReturn([
                'id' => 'pi_underpaid',
                'status' => 'succeeded',
                'amount_received' => 20.00,
                'currency' => 'usd',
                'metadata' => ['salon_id' => (string) $salonA->id, 'plan_id' => (string) $enterprisePlan->id],
            ]);

        $this->actingAs($ownerA)
            ->postJson(route('admin.saas.payment.confirm', ['salon_slug' => $salonA->slug]), [
                'payment_intent_id' => 'pi_underpaid',
                'plan_id' => $enterprisePlan->id,
            ])
            ->assertStatus(422);

        // 3. Valid payment succeeds once, then second replay returns 409
        $mock->shouldReceive('confirmPayment')
            ->twice()
            ->with('pi_valid_once')
            ->andReturn([
                'id' => 'pi_valid_once',
                'status' => 'succeeded',
                'amount_received' => 299.00,
                'currency' => 'usd',
                'metadata' => ['salon_id' => (string) $salonA->id, 'plan_id' => (string) $enterprisePlan->id],
            ]);

        $this->actingAs($ownerA)
            ->postJson(route('admin.saas.payment.confirm', ['salon_slug' => $salonA->slug]), [
                'payment_intent_id' => 'pi_valid_once',
                'plan_id' => $enterprisePlan->id,
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->actingAs($ownerA)
            ->postJson(route('admin.saas.payment.confirm', ['salon_slug' => $salonA->slug]), [
                'payment_intent_id' => 'pi_valid_once',
                'plan_id' => $enterprisePlan->id,
            ])
            ->assertStatus(409);

        $this->assertSame(1, SaasPayment::where('transaction_id', 'pi_valid_once')->count());
    }

    public function test_online_payment_registration_redirects_to_valid_subscription_checkout(): void
    {
        $paidPlan = Plan::create([
            'name' => 'Online Paid Plan',
            'slug' => 'online-paid-' . uniqid(),
            'business_type' => 'both',
            'price' => 49.00,
            'duration_in_days' => 30,
            'trial_days' => 0,
            'features' => ['Booking System'],
            'is_active' => true,
        ]);

        // Seed roles required by SalonRoleSeederService
        $slug = 'online-salon-' . uniqid();

        $response = $this->post(route('saas.register.store'), [
            'salon_name' => 'Online Register Salon',
            'salon_slug' => $slug,
            'name' => 'Online Owner',
            'email' => 'online-owner-' . uniqid() . '@test.local',
            'phone' => '+97450001234',
            'password' => 'SecretPass123',
            'password_confirmation' => 'SecretPass123',
            'business_type' => 'both',
            'plan_id' => $paidPlan->id,
            'payment_method' => 'online',
            'timezone' => 'UTC',
            'currency' => 'USD',
        ]);

        $response->assertRedirect(route('admin.saas.subscription.index', ['salon_slug' => $slug]));

        // Follow redirect should load subscription checkout without CheckSalonApproval loop
        $this->followingRedirects()
            ->get(route('admin.saas.subscription.index', ['salon_slug' => $slug]))
            ->assertOk();
    }

    public function test_stripe_webhook_payment_succeeded_activates_subscription_without_prior_payment_row(): void
    {
        $freePlan = Plan::create([
            'name' => 'Starter',
            'slug' => 'starter-' . uniqid(),
            'business_type' => 'both',
            'price' => 0.00,
            'duration_in_days' => 14,
            'features' => ['Booking System'],
            'is_active' => true,
        ]);

        $paidPlan = Plan::create([
            'name' => 'Growth',
            'slug' => 'growth-' . uniqid(),
            'business_type' => 'both',
            'price' => 149.00,
            'duration_in_days' => 30,
            'features' => ['Booking System', 'POS System'],
            'is_active' => true,
        ]);

        [$salon] = $this->createSalonWithAdmin($freePlan, false);
        $salon->update(['is_active' => false, 'subscription_status' => 'pending']);

        $event = (object) [
            'id' => 'evt_test_1',
            'type' => 'payment_intent.succeeded',
            'data' => (object) [
                'object' => (object) [
                    'id' => 'pi_webhook_only_' . uniqid(),
                    'amount_received' => 14900,
                    'currency' => 'usd',
                    'metadata' => (object) [
                        'salon_id' => (string) $salon->id,
                        'plan_id' => (string) $paidPlan->id,
                    ],
                ],
            ],
        ];

        $controller = new class extends StripeWebhookController {
            public function dispatchTestPayment($paymentIntent): void
            {
                $this->handlePaymentSucceeded($paymentIntent);
            }
        };

        $controller->dispatchTestPayment($event->data->object);

        $salon->refresh();
        $this->assertTrue($salon->is_active);
        $this->assertSame('active', $salon->subscription_status);
        $this->assertSame($paidPlan->id, $salon->activeSubscription->plan_id);
        $this->assertDatabaseHas('saas_payments', [
            'salon_id' => $salon->id,
            'transaction_id' => $event->data->object->id,
            'status' => 'completed',
        ]);
    }

    public function test_super_admin_settings_protect_secrets_and_validate_analytics_and_social_urls(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $settings = app(SettingsService::class);

        $settings->set('stripe_secret_key', 'sk_test_super_secret_value');
        $settings->set('mail_password', 'smtp_secret_pass_value');

        // Stored raw value in DB is JSON-encoded encrypted ciphertext with enc: prefix (never plaintext)
        $rawDbRow = DB::table('settings')->where('key', 'stripe_secret_key')->whereNull('salon_id')->value('value');
        $this->assertStringNotContainsString('sk_test_super_secret_value', (string) $rawDbRow);
        $this->assertStringStartsWith('enc:', (string) json_decode((string) $rawDbRow, true));
        $this->assertSame('sk_test_super_secret_value', $settings->get('stripe_secret_key'));

        // HTML settings page must NEVER leak plaintext secret values
        $page = $this->actingAs($superAdmin)->get(route('admin.system-settings.index'))->assertOk();
        $page->assertDontSee('sk_test_super_secret_value', false);
        $page->assertDontSee('smtp_secret_pass_value', false);

        // Blank secret fields on update preserve existing secrets
        $this->actingAs($superAdmin)->put(route('admin.system-settings.update'), [
            'app_name' => 'Salon SaaS Platform',
            'app_timezone' => 'UTC',
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i',
            'currency' => 'USD',
            'mail_driver' => 'smtp',
            'mail_from_address' => 'noreply@example.com',
            'mail_from_name' => 'Salon SaaS',
            'stripe_secret_key' => '',
            'mail_password' => '',
        ])->assertRedirect(route('admin.system-settings.index'));

        $this->assertSame('sk_test_super_secret_value', $settings->get('stripe_secret_key'));
        $this->assertSame('smtp_secret_pass_value', $settings->get('mail_password'));

        // Invalid GA ID or javascript: social URL is rejected by validation
        $this->actingAs($superAdmin)->put(route('admin.system-settings.update'), [
            'app_name' => 'Salon SaaS Platform',
            'app_timezone' => 'UTC',
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i',
            'currency' => 'USD',
            'mail_driver' => 'smtp',
            'mail_from_address' => 'noreply@example.com',
            'mail_from_name' => 'Salon SaaS',
            'google_analytics_id' => "G-123';alert(1)//",
            'social_facebook' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['google_analytics_id', 'social_facebook']);
    }

    public function test_system_health_shows_active_failover_banner(): void
    {
        $superAdmin = $this->createSuperAdmin();
        Cache::forever(DatabaseFailoverService::KEY_FAILOVER_ACTIVE, true);
        Cache::forever(DatabaseFailoverService::KEY_FAILOVER_SINCE, now()->toIso8601String());

        // Skip passive DB connection swap middleware in SQLite :memory: test env so the page renders against the test DB
        $this->withoutMiddleware(\App\Http\Middleware\DatabaseHealthCheckMiddleware::class)
            ->actingAs($superAdmin)
            ->get(route('admin.system-health.index'))
            ->assertOk()
            ->assertSee('FAILOVER MODE ACTIVE', false);

        Cache::forget(DatabaseFailoverService::KEY_FAILOVER_ACTIVE);
        Cache::forget(DatabaseFailoverService::KEY_FAILOVER_SINCE);
    }

    public function test_plan_management_preserves_unlimited_max_branches_and_zero_limits(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $plan = Plan::create([
            'name' => 'Custom Plan',
            'slug' => 'custom-plan-' . uniqid(),
            'business_type' => 'both',
            'price' => 59.00,
            'duration_in_days' => 30,
            'features' => ['Multi-Branch Support'],
            'max_branches' => 2,
            'limits' => ['max_services' => 10],
            'is_active' => true,
        ]);

        $this->actingAs($superAdmin)->put(route('admin.plans.update', $plan->id), [
            'name' => 'Custom Plan Updated',
            'business_type' => 'both',
            'price' => 59.00,
            'duration_in_days' => 30,
            'features' => json_encode(['Multi-Branch Support']),
            'max_branches' => '',
            'max_users' => '',
            'limits' => ['max_services' => '0'],
            'is_active' => '1',
        ])->assertRedirect(route('admin.plans.index'));

        $plan->refresh();
        $this->assertNull($plan->max_branches);
        $this->assertSame(0, $plan->limits['max_services']);
    }

    public function test_payment_reject_refund_and_invoice_preserve_metadata_and_salon_audit_id(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $plan = Plan::create([
            'name' => 'Pro Plan',
            'slug' => 'pro-' . uniqid(),
            'business_type' => 'both',
            'price' => 99.00,
            'duration_in_days' => 30,
            'features' => ['Booking System'],
            'is_active' => true,
        ]);

        [$salon, , $sub] = $this->createSalonWithAdmin($plan, false);

        $pendingPayment = SaasPayment::create([
            'salon_id' => $salon->id,
            'subscription_id' => $sub->id,
            'amount' => 99.00,
            'currency' => 'USD',
            'payment_method' => 'manual',
            'transaction_id' => 'MANUAL-REJ-' . uniqid(),
            'status' => 'pending',
        ]);

        $this->actingAs($superAdmin)->post(route('admin.payments.reject', $pendingPayment->id), [
            'rejection_reason' => 'Invalid transfer slip',
        ])->assertRedirect();

        $pendingPayment->refresh();
        $this->assertSame('failed', $pendingPayment->status);
        $this->assertSame('Invalid transfer slip', $pendingPayment->metadata['rejection_reason'] ?? null);

        $audit = SuperAdminAuditLog::where('action', 'payment.reject')->latest('id')->first();
        $this->assertNotNull($audit);
        $this->assertSame($salon->id, (int) $audit->salon_id);

        // Invoice page works safely even if plan is soft-deleted or subscription null
        $completed = SaasPayment::create([
            'salon_id' => $salon->id,
            'subscription_id' => null,
            'amount' => 99.00,
            'currency' => 'USD',
            'payment_method' => 'manual',
            'transaction_id' => 'INV-ORPHAN-' . uniqid(),
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.invoices.show', $completed->id))
            ->assertOk()
            ->assertSee('Platform Subscription');
    }

    public function test_tenant_settings_clear_cache_keeps_platform_cache_and_manager_cannot_cancel_sub(): void
    {
        $plan = Plan::create([
            'name' => 'Manager Boundary Plan',
            'slug' => 'mgr-' . uniqid(),
            'business_type' => 'both',
            'price' => 79.00,
            'duration_in_days' => 30,
            'features' => ['Booking System', 'Customer Management', 'Email Notifications'],
            'is_active' => true,
        ]);

        [$salon, $owner] = $this->createSalonWithAdmin($plan, true);

        $managerRole = Role::withoutGlobalScopes()
            ->where('name', 'manager')
            ->where('salon_id', $salon->id)
            ->firstOrFail();
        $manager = User::factory()->create([
            'salon_id' => $salon->id,
            'email_verified_at' => now(),
            'status' => 'active',
        ]);
        $manager->assignRole($managerRole);

        // Manager cannot cancel subscription (403)
        $this->actingAs($manager)
            ->post(route('admin.saas.subscription.cancel', ['salon_slug' => $salon->slug]))
            ->assertStatus(403);

        // Tenant settings clearCache preserves platform caches
        Cache::put('saas_dashboard_stats', ['mrr' => 999], 3600);
        $this->actingAs($owner)
            ->post(route('admin.saas.settings.clear-cache', ['salon_slug' => $salon->slug]))
            ->assertRedirect();
        $this->assertSame(['mrr' => 999], Cache::get('saas_dashboard_stats'));
    }
}
