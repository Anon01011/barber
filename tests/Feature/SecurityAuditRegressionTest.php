<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Permission;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Salon;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Subscription;
use App\Models\User;
use App\Services\PermissionService;
use App\Services\SalonBackupService;
use App\Services\SalonRoleSeederService;
use App\Services\SettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SecurityAuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected Salon $salonA;
    protected Salon $salonB;
    protected Plan $plan;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (PermissionService::getFlatPermissions() as $permName) {
            Permission::firstOrCreate([
                'name' => $permName,
                'guard_name' => 'web',
            ]);
        }

        $this->plan = Plan::create([
            'name' => 'Audit Plan',
            'slug' => 'audit-plan-' . uniqid(),
            'business_type' => 'both',
            'price' => 99.00,
            'duration_in_days' => 30,
            'features' => [
                'Booking System',
                'POS System',
                'Customer Management',
                'Staff Management',
                'Service Management',
                'Packages',
                'Memberships',
                'Inventory Management',
                'Analytics & Reports',
                'Role Management',
                'data_backup',
            ],
            'max_users' => 50,
            'max_branches' => 10,
            'is_active' => true,
        ]);

        $this->salonA = Salon::create([
            'name' => 'Salon Alpha',
            'slug' => 'salon-alpha-' . uniqid(),
            'email' => 'alpha-' . uniqid() . '@salon.test',
            'phone' => '1112223333',
            'business_type' => 'both',
            'is_active' => true,
            'approval_status' => 'approved',
            'subscription_status' => 'active',
        ]);

        $this->salonB = Salon::create([
            'name' => 'Salon Beta',
            'slug' => 'salon-beta-' . uniqid(),
            'email' => 'beta-' . uniqid() . '@salon.test',
            'phone' => '4445556666',
            'business_type' => 'both',
            'is_active' => true,
            'approval_status' => 'approved',
            'subscription_status' => 'active',
        ]);

        foreach ([$this->salonA, $this->salonB] as $salon) {
            Subscription::create([
                'salon_id' => $salon->id,
                'plan_id' => $this->plan->id,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addDays(30),
                'status' => 'active',
            ]);

            app()->instance('current_salon', $salon);
            SalonRoleSeederService::seedDefaultRoles($salon->id, $this->plan);
        }

        app()->instance('current_salon', $this->salonA);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    protected function makeUser(Salon $salon, string $roleName, array $permissions = []): User
    {
        app()->instance('current_salon', $salon);

        $role = Role::withoutGlobalScopes()
            ->where('name', $roleName)
            ->where('salon_id', $salon->id)
            ->first();

        if (!$role) {
            $role = Role::create([
                'name' => $roleName,
                'guard_name' => 'web',
                'salon_id' => $salon->id,
                'status' => true,
            ]);
            $role->syncPermissions($permissions);
        } elseif (!empty($permissions)) {
            $role->syncPermissions($permissions);
        }

        $user = User::create([
            'name' => ucfirst($roleName) . ' User',
            'email' => $roleName . '-' . uniqid() . '@salon.test',
            'password' => bcrypt('password123'),
            'salon_id' => $salon->id,
            'email_verified_at' => now(),
            'status' => 'active',
        ]);

        $user->assignRole($role);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return $user;
    }

    public function test_pos_index_renders_without_route_not_found_exception(): void
    {
        $posUser = $this->makeUser($this->salonA, 'pos_viewer', ['pos.view']);

        $this->actingAs($posUser)
            ->get("/{$this->salonA->slug}/admin/pos")
            ->assertStatus(200)
            ->assertSee("/{$this->salonA->slug}/admin/pos/customers/:id", false);
    }

    public function test_api_admin_booking_endpoints_enforce_permissions_and_allow_custom_roles(): void
    {
        $viewOnlyUser = $this->makeUser($this->salonA, 'api_booking_viewer', ['bookings.view']);
        $employeeUser = $this->makeUser($this->salonA, 'employee', ['system.view_dashboard', 'bookings.view']);

        $category = ServiceCategory::create([
            'salon_id' => $this->salonA->id,
            'name' => 'Cuts',
            'slug' => 'cuts-' . uniqid(),
            'status' => 'active',
        ]);
        $service = Service::create([
            'salon_id' => $this->salonA->id,
            'category_id' => $category->id,
            'name' => 'Trim',
            'slug' => 'trim-' . uniqid(),
            'duration' => 30,
            'price' => 30,
            'status' => 'active',
        ]);
        $customer = Customer::create([
            'salon_id' => $this->salonA->id,
            'name' => 'API Client',
            'phone' => '9990001111',
            'status' => 'active',
        ]);
        $booking = Booking::create([
            'salon_id' => $this->salonA->id,
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'start_time' => now()->addDay(),
            'end_time' => now()->addDay()->addMinutes(30),
            'amount' => 30,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        $this->actingAs($viewOnlyUser)->getJson("/{$this->salonA->slug}/admin/api/bookings")->assertStatus(200);
        $this->actingAs($viewOnlyUser)->postJson("/{$this->salonA->slug}/admin/bookings", [])->assertStatus(403);
        $this->actingAs($viewOnlyUser)->putJson("/{$this->salonA->slug}/admin/bookings/{$booking->id}", [])->assertStatus(403);
        $this->actingAs($viewOnlyUser)->deleteJson("/{$this->salonA->slug}/admin/bookings/{$booking->id}")->assertStatus(403);

        $this->actingAs($employeeUser)->deleteJson("/{$this->salonA->slug}/admin/bookings/{$booking->id}")->assertStatus(403);

        $customDeleter = $this->makeUser($this->salonA, 'booking_manager_custom', ['bookings.view', 'bookings.delete']);
        $this->actingAs($customDeleter)
            ->deleteJson("/{$this->salonA->slug}/admin/bookings/{$booking->id}")
            ->assertStatus(200);
    }

    public function test_cross_tenant_service_and_staff_ids_are_rejected(): void
    {
        app(SettingsService::class)->set('guest_booking_enabled', true, $this->salonA->id);

        $catB = ServiceCategory::create([
            'salon_id' => $this->salonB->id,
            'name' => 'Beta Cat',
            'slug' => 'beta-cat-' . uniqid(),
            'status' => 'active',
        ]);
        $serviceB = Service::create([
            'salon_id' => $this->salonB->id,
            'category_id' => $catB->id,
            'name' => 'Beta Service',
            'slug' => 'beta-service-' . uniqid(),
            'duration' => 45,
            'price' => 999,
            'status' => 'active',
        ]);
        $staffB = $this->makeUser($this->salonB, 'employee');
        app()->instance('current_salon', $this->salonA);

        $catA = ServiceCategory::create([
            'salon_id' => $this->salonA->id,
            'name' => 'Alpha Cat',
            'slug' => 'alpha-cat-' . uniqid(),
            'status' => 'active',
        ]);
        $serviceA = Service::create([
            'salon_id' => $this->salonA->id,
            'category_id' => $catA->id,
            'name' => 'Alpha Service',
            'slug' => 'alpha-service-' . uniqid(),
            'duration' => 30,
            'price' => 40,
            'status' => 'active',
        ]);
        $customerA = Customer::create([
            'salon_id' => $this->salonA->id,
            'name' => 'Alice Guest',
            'phone' => '7778889990',
            'country_code' => '+91',
            'email' => 'alice@salon.test',
            'status' => 'active',
        ]);
        $bookingA = Booking::create([
            'salon_id' => $this->salonA->id,
            'customer_id' => $customerA->id,
            'service_id' => $serviceA->id,
            'start_time' => now()->addDays(2),
            'end_time' => now()->addDays(2)->addMinutes(30),
            'amount' => 40,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        // 1. Guest available slots rejects Salon B service_id & staff_id
        $this->getJson("/{$this->salonA->slug}/booking/guest/slots?date=" . now()->addDays(2)->format('Y-m-d') . "&service_id={$serviceB->id}&staff_id={$staffB->id}")
            ->assertStatus(422);

        // 2. Guest reschedule rejects Salon B service_id & staff_id, and rejects wrong phone with matching email
        $this->postJson("/{$this->salonA->slug}/booking/guest/reschedule/{$bookingA->id}", [
            'phone' => '7778889990',
            'country_code' => '+91',
            'email' => 'alice@salon.test',
            'date' => now()->addDays(3)->format('Y-m-d'),
            'time' => '11:00',
            'service_id' => $serviceB->id,
            'staff_id' => $staffB->id,
        ])->assertStatus(422);

        $this->postJson("/{$this->salonA->slug}/booking/guest/reschedule/{$bookingA->id}", [
            'phone' => '0000000000',
            'country_code' => '+91',
            'email' => 'alice@salon.test',
            'date' => now()->addDays(3)->format('Y-m-d'),
            'time' => '11:00',
            'service_id' => $serviceA->id,
        ])->assertStatus(404);

        // 3. Admin staff store rejects Salon B service_id
        $adminA = $this->makeUser($this->salonA, 'salon_admin');
        app()->instance('current_salon', $this->salonA);
        $this->actingAs($adminA)
            ->post("/{$this->salonA->slug}/admin/staff", [
                'name' => 'Cross Tenant Staff',
                'status' => 'active',
                'role' => 'employee',
                'services' => [$serviceB->id],
            ])
            ->assertSessionHasErrors('services.0');

        // 4. Customer portal store rejects Salon B staff_id
        $customerUserA = $this->makeUser($this->salonA, 'customer');
        Customer::create([
            'salon_id' => $this->salonA->id,
            'name' => $customerUserA->name,
            'email' => $customerUserA->email,
            'phone' => '5556667770',
            'status' => 'active',
        ]);
        $this->actingAs($customerUserA)
            ->postJson("/{$this->salonA->slug}/customer/appointments", [
                'service_ids' => [$serviceA->id],
                'staff_id' => $staffB->id,
                'date' => now()->addDays(2)->format('Y-m-d'),
                'time' => '12:00',
            ])
            ->assertStatus(422);
    }

    public function test_backup_import_strips_unknown_columns_and_foreign_salon_ids(): void
    {
        $payload = json_encode([
            'version' => '2.0',
            'data' => [
                'service_categories' => [
                    [
                        'id' => 999,
                        'salon_id' => $this->salonB->id,
                        'name' => 'Imported Grooming',
                        'slug' => 'imported-grooming-' . uniqid(),
                        'status' => 'active',
                        'evil_column' => 'should_be_stripped',
                    ],
                ],
                'services' => [
                    [
                        'id' => 888,
                        'salon_id' => $this->salonB->id,
                        'category_id' => 777777, // non-existent in import map -> must become null, not foreign FK
                        'name' => 'Imported Fade',
                        'slug' => 'imported-fade-' . uniqid(),
                        'duration' => 30,
                        'price' => 45,
                        'status' => 'active',
                        'unexpected_field' => ['nested' => 'data'],
                    ],
                ],
            ],
        ]);

        $service = app(SalonBackupService::class);
        $result = $service->import($this->salonA->id, $payload);

        $this->assertTrue($result['success']);
        $this->assertSame(1, $result['restored']['service_categories']);
        $this->assertSame(1, $result['restored']['services']);

        $importedCategory = DB::table('service_categories')->where('name', 'Imported Grooming')->first();
        $importedService = DB::table('services')->where('name', 'Imported Fade')->first();

        $this->assertSame($this->salonA->id, (int) $importedCategory->salon_id);
        $this->assertSame($this->salonA->id, (int) $importedService->salon_id);
        $this->assertNull($importedService->category_id);
    }

    public function test_notification_scripts_sanitize_html_and_do_not_reference_msgEl(): void
    {
        $appScriptsSource = file_get_contents(resource_path('views/components/layout/app-scripts.blade.php'));
        $notificationsSource = file_get_contents(resource_path('views/components/notifications.blade.php'));

        $this->assertStringNotContainsString('msgEl', $appScriptsSource);
        $this->assertStringContainsString('_sanitizeHtml', $appScriptsSource);
        $this->assertStringContainsString('_sanitizeHtml', $notificationsSource);
        $this->assertStringContainsString('_escapeText', $notificationsSource);
    }
}
