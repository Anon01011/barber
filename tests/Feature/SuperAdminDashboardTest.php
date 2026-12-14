<?php

namespace Tests\Feature;

use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Models\Permission;
use App\Models\Plan;
use App\Models\Rating;
use App\Models\Role;
use App\Models\SaasPayment;
use App\Models\Salon;
use App\Models\Subscription;
use App\Models\User;
use App\Services\PermissionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SuperAdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (PermissionService::getFlatPermissions() as $permName) {
            Permission::firstOrCreate([
                'name' => $permName,
                'guard_name' => 'web',
            ]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        DashboardController::clearCache();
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

    public function test_super_admin_dashboard_computes_real_revenue_trend_mrr_and_health_metrics(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $proPlan = Plan::create([
            'name' => 'Pro Barber Plan',
            'slug' => 'pro-barber-' . uniqid(),
            'business_type' => 'both',
            'price' => 120.00,
            'duration_in_days' => 30,
            'features' => ['Booking System', 'POS System'],
            'max_users' => 25,
            'max_branches' => 5,
            'is_active' => true,
        ]);

        $salonPaid = Salon::create([
            'name' => 'Alpha Grooming',
            'slug' => 'alpha-grooming-' . uniqid(),
            'email' => 'alpha@salon.test',
            'phone' => '1112223333',
            'business_type' => 'barber',
            'is_active' => true,
            'subscription_status' => 'active',
        ]);

        $salonTrial = Salon::create([
            'name' => 'Beta Studio',
            'slug' => 'beta-studio-' . uniqid(),
            'email' => 'beta@salon.test',
            'phone' => '4445556666',
            'business_type' => 'salon',
            'is_active' => true,
            'subscription_status' => 'active',
        ]);

        $paidSub = Subscription::create([
            'salon_id' => $salonPaid->id,
            'plan_id' => $proPlan->id,
            'starts_at' => now()->subMonths(2),
            'ends_at' => now()->addDays(20),
            'trial_ends_at' => null,
            'status' => 'active',
        ]);

        Subscription::create([
            'salon_id' => $salonTrial->id,
            'plan_id' => $proPlan->id,
            'starts_at' => now()->subDays(9),
            'ends_at' => now()->addDays(5),
            'trial_ends_at' => now()->addDays(5),
            'status' => 'active',
        ]);

        // Payment created 2 months ago, approved/paid last month (should attribute to last month via paid_at)
        $lastMonthDate = now()->subMonthNoOverflow()->startOfMonth()->addDays(5);
        $olderPayment = SaasPayment::create([
            'salon_id' => $salonPaid->id,
            'subscription_id' => $paidSub->id,
            'amount' => 100.00,
            'currency' => 'USD',
            'payment_method' => 'manual',
            'transaction_id' => 'TXN-LAST-' . uniqid(),
            'status' => 'completed',
            'paid_at' => $lastMonthDate,
        ]);
        $olderPayment->timestamps = false;
        $olderPayment->created_at = now()->subMonthsNoOverflow(2);
        $olderPayment->save();

        // Payment collected in the current calendar month
        SaasPayment::create([
            'salon_id' => $salonPaid->id,
            'subscription_id' => $paidSub->id,
            'amount' => 150.00,
            'currency' => 'USD',
            'payment_method' => 'stripe',
            'transaction_id' => 'TXN-CURR-' . uniqid(),
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        $rater = User::factory()->create(['salon_id' => $salonPaid->id]);
        Rating::create([
            'salon_id' => $salonPaid->id,
            'customer_id' => $rater->id,
            'rating' => 5,
            'comment' => 'Great service',
        ]);

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.super.dashboard'))
            ->assertOk();

        $trend = $response->viewData('revenueTrend');
        $stats = $response->viewData('stats');
        $health = $response->viewData('subscriptionHealth');

        $this->assertCount(12, $trend);
        $byMonth = collect($trend)->keyBy('month');
        $this->assertSame(100.0, (float) $byMonth->get($lastMonthDate->format('M Y'))['revenue']);
        $this->assertSame(150.0, (float) $byMonth->get(now()->format('M Y'))['revenue']);

        $this->assertSame(150.0, (float) $stats['this_month_revenue']);
        $this->assertSame(120.0, (float) $stats['mrr']);
        $this->assertSame(1440.0, (float) $stats['arr']);
        $this->assertSame(50.0, (float) $response->viewData('momGrowth'));

        $this->assertSame(['trial' => 1, 'paid' => 1, 'expiring_soon' => 1], $health);
        $this->assertSame(5.0, (float) $response->viewData('avgRating'));
        $this->assertSame(1, $response->viewData('totalReviews'));
        $this->assertCount(1, $response->viewData('planDistribution'));
        $this->assertSame(250.0, (float) $response->viewData('revenueByPlan')->first()->total_revenue);

        $response->assertSee('150.00');
        $response->assertSee('120.00');
        $response->assertSee('50.0%');
    }

    public function test_approving_pending_saas_payment_invalidates_dashboard_cache_immediately(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $plan = Plan::create([
            'name' => 'Growth Plan',
            'slug' => 'growth-' . uniqid(),
            'business_type' => 'both',
            'price' => 200.00,
            'duration_in_days' => 30,
            'features' => ['Booking System'],
            'is_active' => true,
        ]);

        $salon = Salon::create([
            'name' => 'Cache Test Salon',
            'slug' => 'cache-salon-' . uniqid(),
            'email' => 'cache@salon.test',
            'phone' => '7778889999',
            'business_type' => 'both',
            'is_active' => false,
            'subscription_status' => 'pending',
        ]);

        $sub = Subscription::create([
            'salon_id' => $salon->id,
            'plan_id' => $plan->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
            'status' => 'pending',
        ]);

        $pendingPayment = SaasPayment::create([
            'salon_id' => $salon->id,
            'subscription_id' => $sub->id,
            'amount' => 200.00,
            'currency' => 'USD',
            'payment_method' => 'manual',
            'transaction_id' => 'MANUAL-PENDING-' . uniqid(),
            'status' => 'pending',
            'metadata' => ['type' => 'renewal'],
        ]);

        $salon->update(['subscription_id' => $sub->id]);

        // Warm dashboard cache while payment is still pending (revenue = 0)
        $initial = $this->actingAs($superAdmin)->get(route('admin.super.dashboard'))->assertOk();
        $this->assertSame(0.0, (float) $initial->viewData('stats')['this_month_revenue']);

        // Approve the pending payment
        $this->actingAs($superAdmin)
            ->post(route('admin.payments.approve', $pendingPayment->id))
            ->assertRedirect();

        $this->assertSame('completed', $pendingPayment->fresh()->status);

        // Dashboard cache must be cleared so subsequent load shows 200.00 immediately
        $afterApproval = $this->actingAs($superAdmin)->get(route('admin.super.dashboard'))->assertOk();
        $byMonth = collect($afterApproval->viewData('revenueTrend'))->keyBy('month');

        $this->assertSame(200.0, (float) $afterApproval->viewData('stats')['this_month_revenue']);
        $this->assertSame(200.0, (float) $byMonth->get(now()->format('M Y'))['revenue']);
    }

    public function test_updating_salon_trial_date_and_plan_syncs_index_edit_and_show_day_counts(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $trialPlan = Plan::create([
            'name' => 'Trial Both',
            'slug' => 'trial-both-' . uniqid(),
            'business_type' => 'both',
            'price' => 0.00,
            'duration_in_days' => 14,
            'features' => ['Booking System'],
            'is_active' => true,
        ]);

        $paidPlan = Plan::create([
            'name' => 'Salon Pro',
            'slug' => 'salon-pro-' . uniqid(),
            'business_type' => 'both',
            'price' => 99.00,
            'duration_in_days' => 30,
            'features' => ['Booking System', 'POS System'],
            'is_active' => true,
        ]);

        $owner = User::factory()->create([
            'email' => 'tunisia-owner@salon.test',
            'phone' => '+97450433948',
            'status' => 'active',
        ]);

        $salon = Salon::create([
            'name' => 'Tunisia Salon',
            'slug' => 'tunisia-salon-' . uniqid(),
            'email' => 'tunisia@salon.test',
            'phone' => '+97450433949',
            'business_type' => 'both',
            'owner_id' => $owner->id,
            'is_active' => true,
            'subscription_status' => 'active',
            'timezone' => 'UTC',
            'currency' => 'USD',
        ]);
        $owner->update(['salon_id' => $salon->id]);

        // Initial trial subscription expiring today (previously showed "Expires today" even after editing trial_ends_at)
        $sub = Subscription::create([
            'salon_id' => $salon->id,
            'plan_id' => $trialPlan->id,
            'starts_at' => now()->subDays(14),
            'ends_at' => now()->endOfDay(),
            'trial_ends_at' => now()->endOfDay(),
            'status' => 'active',
        ]);
        $salon->update(['subscription_id' => $sub->id]);

        // Update ONLY custom trial_ends_at to +84 days while keeping the same plan
        $targetTrialDate = now()->addDays(84)->format('Y-m-d');
        $this->actingAs($superAdmin)
            ->put(route('admin.salons.update', $salon), [
                'name' => $salon->name,
                'business_type' => 'both',
                'email' => $salon->email,
                'phone' => $salon->phone,
                'is_active' => '1',
                'plan_id' => $trialPlan->id,
                'trial_ends_at' => $targetTrialDate,
                'subscription_ends_at' => now()->format('Y-m-d'),
                'owner_name' => $owner->name,
                'owner_email' => $owner->email,
                'owner_phone' => $owner->phone,
                'timezone' => 'UTC',
                'currency' => 'USD',
            ])
            ->assertRedirect(route('admin.salons.show', $salon));

        $salon->refresh();
        $sub->refresh();

        $this->assertSame($targetTrialDate, $salon->trial_ends_at->format('Y-m-d'));
        $this->assertSame($targetTrialDate, $sub->trial_ends_at->format('Y-m-d'));
        $this->assertSame($targetTrialDate, $sub->ends_at->format('Y-m-d'));
        $this->assertSame(84, $sub->daysUntilExpiration());
        $this->assertSame(84, $salon->trialDaysLeft());
        $this->assertTrue($salon->isActive());
        $this->assertTrue($salon->isOnTrial());

        // Index, Show, and Edit pages all display integer 84d remaining consistently
        $this->actingAs($superAdmin)
            ->get(route('admin.salons.index'))
            ->assertOk()
            ->assertSee('84d remaining')
            ->assertDontSee('Expires today');

        $this->actingAs($superAdmin)
            ->get(route('admin.salons.show', $salon))
            ->assertOk()
            ->assertSee('84 days remaining');

        $this->actingAs($superAdmin)
            ->get(route('admin.salons.edit', $salon))
            ->assertOk()
            ->assertSee('84d remaining')
            ->assertSee('value="' . $targetTrialDate . '"', false);

        // Assigning a new plan with custom subscription_ends_at (+45 days) applies the exact custom end date
        $customEndDate = now()->addDays(45)->format('Y-m-d');
        $this->actingAs($superAdmin)
            ->put(route('admin.salons.update', $salon), [
                'name' => $salon->name,
                'business_type' => 'both',
                'email' => $salon->email,
                'phone' => $salon->phone,
                'is_active' => '1',
                'plan_id' => $paidPlan->id,
                'trial_ends_at' => '',
                'subscription_ends_at' => $customEndDate,
                'owner_name' => $owner->name,
                'owner_email' => $owner->email,
                'owner_phone' => $owner->phone,
                'timezone' => 'UTC',
                'currency' => 'USD',
            ])
            ->assertRedirect();

        $salon->refresh();
        $newSub = $salon->activeSubscription()->first();
        $this->assertSame($paidPlan->id, $newSub->plan_id);
        $this->assertSame($customEndDate, $newSub->ends_at->format('Y-m-d'));
        $this->assertSame(45, $newSub->daysUntilExpiration());

        $this->actingAs($superAdmin)
            ->get(route('admin.salons.index'))
            ->assertOk()
            ->assertSee('45d remaining');

        // Standalone Free Trial salon without subscription counts integer days and isActive() === true
        $freeTrialSalon = Salon::create([
            'name' => 'Free Trial Standalone',
            'slug' => 'free-trial-' . uniqid(),
            'email' => 'freetrial@salon.test',
            'phone' => '+97450433950',
            'business_type' => 'barber',
            'is_active' => true,
            'trial_ends_at' => now()->addDays(10)->addHours(4),
        ]);

        $this->assertTrue($freeTrialSalon->isActive());
        $this->assertSame(10, $freeTrialSalon->trialDaysLeft());

        $this->actingAs($superAdmin)
            ->get(route('admin.salons.index'))
            ->assertOk()
            ->assertSee('10d remaining');

        // Re-assigning the SAME plan to a salon whose previous subscription expired must create a fresh 30d active subscription
        $expiredOwner = User::factory()->create([
            'email' => 'expired-owner@salon.test',
            'phone' => '+97450433951',
            'status' => 'active',
        ]);
        $expiredSalon = Salon::create([
            'name' => 'New Barber Expired',
            'slug' => 'new-barber-expired-' . uniqid(),
            'email' => 'expired@salon.test',
            'phone' => '+97450433952',
            'business_type' => 'barber',
            'owner_id' => $expiredOwner->id,
            'is_active' => true,
            'subscription_status' => 'active',
            'trial_ends_at' => now()->subDays(7)->endOfDay(),
            'timezone' => 'UTC',
            'currency' => 'USD',
        ]);
        $expiredOwner->update(['salon_id' => $expiredSalon->id]);

        $expiredSub = Subscription::create([
            'salon_id' => $expiredSalon->id,
            'plan_id' => $paidPlan->id,
            'starts_at' => now()->subDays(21),
            'ends_at' => now()->subDays(7),
            'trial_ends_at' => now()->subDays(7)->endOfDay(),
            'status' => 'active',
        ]);
        $expiredSalon->update(['subscription_id' => $expiredSub->id]);

        $this->assertNull($expiredSalon->activeSubscription()->first());

        $this->actingAs($superAdmin)
            ->put(route('admin.salons.update', $expiredSalon), [
                'name' => $expiredSalon->name,
                'business_type' => 'barber',
                'email' => $expiredSalon->email,
                'phone' => $expiredSalon->phone,
                'is_active' => '1',
                'plan_id' => $paidPlan->id,
                'trial_ends_at' => $expiredSalon->trial_ends_at->format('Y-m-d'),
                'subscription_ends_at' => '',
                'owner_name' => $expiredOwner->name,
                'owner_email' => $expiredOwner->email,
                'owner_phone' => $expiredOwner->phone,
                'timezone' => 'UTC',
                'currency' => 'USD',
            ])
            ->assertRedirect(route('admin.salons.show', $expiredSalon));

        $expiredSalon->refresh();
        $reassignedSub = $expiredSalon->activeSubscription()->first();
        $this->assertNotNull($reassignedSub);
        $this->assertSame($paidPlan->id, $reassignedSub->plan_id);
        $this->assertSame('active', $reassignedSub->status);
        $this->assertSame(30, $reassignedSub->daysUntilExpiration());
        $this->assertSame('expired', $expiredSub->fresh()->status);

        $this->actingAs($superAdmin)
            ->get(route('admin.salons.index'))
            ->assertOk()
            ->assertSee('30d remaining');
    }

    public function test_tenant_dashboard_and_subscription_display_integer_trial_days(): void
    {
        $salon = Salon::create([
            'name' => 'Trial Precision Salon',
            'slug' => 'trial-precision-' . uniqid(),
            'email' => 'trial-precision@salon.test',
            'phone' => '+97450433955',
            'business_type' => 'both',
            'is_active' => true,
            'subscription_status' => 'active',
            'trial_ends_at' => now()->addDays(14)->subSeconds(70),
            'timezone' => 'UTC',
            'currency' => 'USD',
        ]);

        \App\Services\SalonRoleSeederService::seedDefaultRoles($salon->id);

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

        $this->assertTrue($salon->isOnTrial());
        $this->assertSame(14, $salon->trialDaysLeft());

        // Verify the exact trial badge snippet in resources/views/dashboard.blade.php renders whole integer days
        $this->actingAs($owner);
        $dashboardView = file_get_contents(resource_path('views/dashboard.blade.php'));
        $this->assertSame(1, preg_match('/@if\(auth\(\)->user\(\)->salon\).*?@elseif\(\$tenantSalon->plan\).*?@endif\s*@endif/s', $dashboardView, $matches));
        $renderedBadge = \Illuminate\Support\Facades\Blade::render($matches[0]);
        $this->assertStringContainsString('Trial: 14 days left', $renderedBadge);
        $this->assertDoesNotMatchRegularExpression('/Trial:\s*13\.\d+/', $renderedBadge);

        $subscriptionResponse = $this->actingAs($owner)
            ->get(route('admin.saas.subscription.index', ['salon_slug' => $salon->slug]))
            ->assertOk();

        $subscriptionResponse->assertSee('14 days', false);
        $this->assertDoesNotMatchRegularExpression('/13\.\d+\s+days/', $subscriptionResponse->getContent());
    }

    public function test_non_super_admin_cannot_access_super_admin_dashboard(): void
    {
        $regularUser = User::factory()->create([
            'salon_id' => null,
            'email_verified_at' => now(),
            'status' => 'active',
        ]);

        $this->actingAs($regularUser)
            ->get(route('admin.super.dashboard'))
            ->assertStatus(403);
    }
}
