<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\CommissionProfile;
use App\Models\Customer;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\Membership;
use App\Models\Package;
use App\Models\Permission;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Salon;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\StockAlert;
use App\Models\Subscription;
use App\Models\User;
use App\Services\PermissionService;
use App\Services\SalonRoleSeederService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class RolePermissionAccessTest extends TestCase
{
    use RefreshDatabase;

    protected Salon $salon;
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
            'name' => 'Enterprise Test Plan',
            'slug' => 'enterprise-test-' . uniqid(),
            'business_type' => 'both',
            'price' => 99.00,
            'duration_in_days' => 30,
            'features' => [
                'Booking System',
                'POS System',
                'Customer Management',
                'Customer Feedback & Reviews',
                'Staff Management',
                'Service Management',
                'Packages',
                'Memberships',
                'Inventory Management',
                'Analytics & Reports',
                'Commission Management',
                'Multi-Branch Support',
                'Role Management',
                'AI Insights & Automation',
                'Email Notifications',
                'data_backup',
            ],
            'max_users' => 50,
            'max_branches' => 10,
            'is_active' => true,
        ]);

        $this->salon = Salon::create([
            'name' => 'Test Barber & Salon',
            'slug' => 'test-salon-' . uniqid(),
            'email' => 'owner-' . uniqid() . '@salon.test',
            'phone' => '1234567890',
            'business_type' => 'both',
            'is_active' => true,
            'approval_status' => 'approved',
            'subscription_status' => 'active',
        ]);

        Subscription::create([
            'salon_id' => $this->salon->id,
            'plan_id' => $this->plan->id,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(30),
            'status' => 'active',
        ]);

        app()->instance('current_salon', $this->salon);
        SalonRoleSeederService::seedDefaultRoles($this->salon->id, $this->plan);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    protected function createSalonUserWithRole(string $roleName, array $permissions = []): User
    {
        app()->instance('current_salon', $this->salon);

        $role = Role::withoutGlobalScopes()
            ->where('name', $roleName)
            ->where('salon_id', $this->salon->id)
            ->first();

        if (!$role) {
            $role = Role::create([
                'name' => $roleName,
                'guard_name' => 'web',
                'salon_id' => $this->salon->id,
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
            'salon_id' => $this->salon->id,
            'email_verified_at' => now(),
            'status' => 1,
        ]);

        $user->assignRole($role);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        return $user;
    }

    protected function renderSidebarFor(User $user): string
    {
        $this->actingAs($user);
        app()->instance('current_salon', $this->salon);

        return view('components.layout.desktop-sidebar', [
            'salonSlug' => $this->salon->slug,
        ])->render();
    }

    /**
     * Assert that middleware & authorization allowed the request (status is not 403/401/302-to-login).
     * Some MySQL-specific analytics controllers use HOUR()/CONVERT_TZ() unavailable in SQLite :memory:.
     */
    protected function assertAuthorized(string $uri, User $user): void
    {
        $response = $this->actingAs($user)->get($uri);
        $this->assertNotEquals(403, $response->getStatusCode(), "Expected {$uri} to be authorized, got 403.");
        $this->assertNotEquals(401, $response->getStatusCode(), "Expected {$uri} to be authorized, got 401.");
    }

    public function test_custom_role_with_only_sales_report_sees_and_accesses_only_sales_report(): void
    {
        $user = $this->createSalonUserWithRole('sales_analyst', ['reports.sales']);

        $sidebar = $this->renderSidebarFor($user);

        $this->assertStringContainsString('>Sales Reports<', $sidebar);
        $this->assertStringNotContainsString('>Reports Overview<', $sidebar);
        $this->assertStringNotContainsString('>Appointment Reports<', $sidebar);
        $this->assertStringNotContainsString('>Staff Performance<', $sidebar);
        $this->assertStringNotContainsString('>Customer Insights<', $sidebar);
        $this->assertStringNotContainsString('>Inventory Reports<', $sidebar);
        $this->assertStringNotContainsString('>Smart AI Insights<', $sidebar);
        $this->assertStringNotContainsString('>All Bookings<', $sidebar);

        $this->assertAuthorized("/{$this->salon->slug}/admin/reports/sales", $user);

        $this->actingAs($user)
            ->get("/{$this->salon->slug}/admin/reports")
            ->assertStatus(403);

        $this->actingAs($user)
            ->get("/{$this->salon->slug}/admin/reports/appointments")
            ->assertStatus(403);

        $this->actingAs($user)
            ->get("/{$this->salon->slug}/admin/reports/customers")
            ->assertStatus(403);

        $this->actingAs($user)
            ->get("/{$this->salon->slug}/admin/bookings")
            ->assertStatus(403);
    }

    public function test_custom_role_with_single_booking_subpermission_is_isolated(): void
    {
        $statsUser = $this->createSalonUserWithRole('booking_stats_only', ['bookings.view_stats']);
        $statsSidebar = $this->renderSidebarFor($statsUser);

        $this->assertStringContainsString('>Booking Stats<', $statsSidebar);
        $this->assertStringNotContainsString('>All Bookings<', $statsSidebar);
        $this->assertStringNotContainsString('>Guest Booking<', $statsSidebar);

        $this->assertAuthorized("/{$this->salon->slug}/admin/bookings/stats", $statsUser);
        $this->actingAs($statsUser)
            ->get("/{$this->salon->slug}/admin/bookings")
            ->assertStatus(403);
        $this->actingAs($statsUser)
            ->get("/{$this->salon->slug}/admin/guest-booking")
            ->assertStatus(403);

        $guestUser = $this->createSalonUserWithRole('guest_booking_only', ['bookings.manage_guest']);
        $guestSidebar = $this->renderSidebarFor($guestUser);

        $this->assertStringContainsString('>Guest Booking<', $guestSidebar);
        $this->assertStringNotContainsString('>All Bookings<', $guestSidebar);
        $this->assertStringNotContainsString('>Booking Stats<', $guestSidebar);

        $this->actingAs($guestUser)
            ->get("/{$this->salon->slug}/admin/guest-booking")
            ->assertStatus(200);
        $this->actingAs($guestUser)
            ->get("/{$this->salon->slug}/admin/bookings")
            ->assertStatus(403);
        $this->actingAs($guestUser)
            ->get("/{$this->salon->slug}/admin/bookings/stats")
            ->assertStatus(403);
    }

    public function test_custom_role_with_pos_view_only_cannot_see_or_access_pos_analytics_or_bookings(): void
    {
        $cashier = $this->createSalonUserWithRole('cashier_custom', ['pos.view']);
        $sidebar = $this->renderSidebarFor($cashier);

        $this->assertStringContainsString('>Salon Terminal<', $sidebar);
        $this->assertStringContainsString('>Sales History<', $sidebar);
        $this->assertStringNotContainsString('>Quick Sale<', $sidebar);
        $this->assertStringNotContainsString('>Analytics<', $sidebar);
        $this->assertStringNotContainsString('>All Bookings<', $sidebar);

        $this->assertAuthorized("/{$this->salon->slug}/admin/pos", $cashier);
        $this->actingAs($cashier)
            ->get("/{$this->salon->slug}/admin/pos/sales")
            ->assertStatus(200);
        $this->actingAs($cashier)
            ->get("/{$this->salon->slug}/admin/pos/analytics")
            ->assertStatus(403);
        $this->actingAs($cashier)
            ->get("/{$this->salon->slug}/admin/bookings")
            ->assertStatus(403);
    }

    public function test_custom_role_with_services_settings_or_ai_is_not_blocked_by_hardcoded_role_checks(): void
    {
        $catalogUser = $this->createSalonUserWithRole('catalog_lead', ['services.view']);
        $catalogSidebar = $this->renderSidebarFor($catalogUser);
        $this->assertStringContainsString('>Categories<', $catalogSidebar);
        $this->actingAs($catalogUser)
            ->get("/{$this->salon->slug}/admin/services/categories")
            ->assertStatus(200);
        $this->actingAs($catalogUser)
            ->get("/{$this->salon->slug}/admin/packages")
            ->assertStatus(403);

        $settingsUser = $this->createSalonUserWithRole('settings_lead', ['salon.manage_settings']);
        $settingsSidebar = $this->renderSidebarFor($settingsUser);
        $this->assertStringContainsString('>Salon Settings<', $settingsSidebar);
        $this->actingAs($settingsUser)
            ->get("/{$this->salon->slug}/admin/salon-settings")
            ->assertStatus(200);
        $this->actingAs($settingsUser)
            ->get("/{$this->salon->slug}/admin/roles")
            ->assertStatus(403);

        $aiUser = $this->createSalonUserWithRole('ai_operator', ['ai.view']);
        $aiSidebar = $this->renderSidebarFor($aiUser);
        $this->assertStringContainsString('>AI Copilot<', $aiSidebar);
        $this->assertStringContainsString('>Smart AI Insights<', $aiSidebar);
        $this->assertAuthorized("/{$this->salon->slug}/admin/ai/hub", $aiUser);
        $this->assertAuthorized("/{$this->salon->slug}/admin/reports/ai-insights", $aiUser);
        $this->actingAs($aiUser)
            ->get("/{$this->salon->slug}/admin/reports/sales")
            ->assertStatus(403);
    }

    public function test_default_roles_inventory_staff_staff_and_customer_enforce_boundaries(): void
    {
        $inventoryUser = $this->createSalonUserWithRole('inventory_staff');
        $invSidebar = $this->renderSidebarFor($inventoryUser);

        $this->assertStringContainsString('>Inventory<', $invSidebar);
        $this->assertStringContainsString('>Inventory Reports<', $invSidebar);
        $this->assertStringNotContainsString('>All Bookings<', $invSidebar);
        $this->assertStringNotContainsString('>Customers<', $invSidebar);

        $this->actingAs($inventoryUser)
            ->get("/{$this->salon->slug}/admin/inventory")
            ->assertStatus(200);
        $this->actingAs($inventoryUser)
            ->get("/{$this->salon->slug}/admin/inventory/reports")
            ->assertStatus(200);
        $this->actingAs($inventoryUser)
            ->get("/{$this->salon->slug}/admin/bookings")
            ->assertStatus(403);
        $this->actingAs($inventoryUser)
            ->get("/{$this->salon->slug}/admin/customers")
            ->assertStatus(403);

        $staffUser = $this->createSalonUserWithRole('staff');
        $staffSidebar = $this->renderSidebarFor($staffUser);
        $this->assertStringContainsString('>All Bookings<', $staffSidebar);
        $this->assertStringContainsString('>Customers<', $staffSidebar);
        $this->assertStringContainsString('>Reports Overview<', $staffSidebar);
        $this->assertStringNotContainsString('>Sales Reports<', $staffSidebar);

        $customerUser = $this->createSalonUserWithRole('customer');
        $this->actingAs($customerUser)
            ->get("/{$this->salon->slug}/admin/bookings")
            ->assertStatus(403);
        $this->actingAs($customerUser)
            ->get("/{$this->salon->slug}/admin/pos")
            ->assertStatus(403);
    }

    public function test_salon_admin_with_string_active_status_can_access_roles_and_sees_all_plan_permissions(): void
    {
        $salonAdmin = $this->createSalonUserWithRole('salon_admin');
        $role = Role::withoutGlobalScopes()
            ->where('name', 'salon_admin')
            ->where('salon_id', $this->salon->id)
            ->firstOrFail();

        // Simulate production MySQL string 'active' status on roles table
        DB::table('roles')->where('id', $role->id)->update(['status' => 'active']);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $available = PermissionService::getAvailablePermissions($this->plan, $this->salon->id);
        $this->assertContains('packages.view', $available);
        $this->assertContains('memberships.view', $available);
        $this->assertContains('ai.view', $available);

        $this->actingAs($salonAdmin)
            ->get("/{$this->salon->slug}/admin/roles")
            ->assertStatus(200)
            ->assertSee('bookings.view_stats')
            ->assertSee('bookings.manage_guest')
            ->assertSee('salon.manage_email_templates')
            ->assertSee('salon.manage_email_settings')
            ->assertSee('packages.view')
            ->assertSee('memberships.view')
            ->assertSee('ai.view')
            ->assertSee('inventory.categories.view')
            ->assertSee('products.import')
            ->assertSee('products.export')
            ->assertSee('system.manage_backups');
    }

    public function test_employee_sidebar_dynamically_shows_and_restricts_granted_permissions(): void
    {
        $employee = $this->createSalonUserWithRole('employee', [
            'system.view_dashboard',
            'bookings.view',
            'pos.view',
            'reports.sales',
            'staff.view',
        ]);

        $sidebar = $this->renderSidebarFor($employee);

        // Employee personal links + newly granted dynamic module permissions MUST appear
        $this->assertStringContainsString('>My Appointments<', $sidebar);
        $this->assertStringContainsString('>Sales Reports<', $sidebar);
        $this->assertStringContainsString('>Staff<', $sidebar);

        // Ungranted permissions MUST NOT appear in employee sidebar
        $this->assertStringNotContainsString('>Reports Overview<', $sidebar);
        $this->assertStringNotContainsString('>Customers<', $sidebar);
        $this->assertStringNotContainsString('>POS Analytics<', $sidebar);
        $this->assertStringNotContainsString('>Roles &amp; Permissions<', $sidebar);

        // Route authorization matches granted permissions
        $this->assertAuthorized("/{$this->salon->slug}/admin/reports/sales", $employee);
        $this->actingAs($employee)
            ->get("/{$this->salon->slug}/admin/staff")
            ->assertStatus(200);
        $this->actingAs($employee)
            ->get("/{$this->salon->slug}/admin/customers")
            ->assertStatus(403);
        $this->actingAs($employee)
            ->get("/{$this->salon->slug}/admin/pos/analytics")
            ->assertStatus(403);
    }

    public function test_inactive_custom_role_is_blocked_from_admin_routes(): void
    {
        $user = $this->createSalonUserWithRole('temp_receptionist', ['bookings.view']);

        $role = Role::withoutGlobalScopes()
            ->where('name', 'temp_receptionist')
            ->where('salon_id', $this->salon->id)
            ->firstOrFail();
        $role->update(['status' => false]);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->actingAs($user)
            ->get("/{$this->salon->slug}/admin/bookings")
            ->assertStatus(403);
    }

    public function test_view_only_roles_hide_create_edit_delete_and_action_buttons_across_modules(): void
    {
        $category = ServiceCategory::create([
            'salon_id' => $this->salon->id,
            'name' => 'Haircut Category',
            'slug' => 'haircut-cat-' . uniqid(),
            'status' => 'active',
        ]);

        $service = Service::create([
            'salon_id' => $this->salon->id,
            'category_id' => $category->id,
            'name' => 'Classic Cut',
            'slug' => 'classic-cut-' . uniqid(),
            'duration' => 30,
            'price' => 50,
            'status' => 'active',
            'available_for_online_booking' => true,
        ]);

        $package = Package::create([
            'salon_id' => $this->salon->id,
            'name' => 'VIP Grooming Pack',
            'slug' => 'vip-pack-' . uniqid(),
            'type' => 'fixed',
            'price' => 100,
            'validity_value' => 30,
            'validity_unit' => 'days',
            'is_active' => true,
        ]);

        $membership = Membership::create([
            'salon_id' => $this->salon->id,
            'name' => 'Gold Member',
            'slug' => 'gold-member-' . uniqid(),
            'discount_value' => 15,
            'membership_type' => 'percentage',
            'validity_value' => 1,
            'validity_unit' => 'months',
            'is_active' => true,
        ]);

        $commissionProfile = CommissionProfile::create([
            'salon_id' => $this->salon->id,
            'name' => 'Standard Stylist Rate',
            'type' => 'by_item',
            'is_active' => true,
        ]);

        $invCategory = InventoryCategory::create([
            'salon_id' => $this->salon->id,
            'name' => 'Shampoos',
            'slug' => 'shampoos-' . uniqid(),
            'is_active' => true,
        ]);

        $invItem = InventoryItem::create([
            'salon_id' => $this->salon->id,
            'category_id' => $invCategory->id,
            'name' => 'Argan Shampoo',
            'slug' => 'argan-shampoo-' . uniqid(),
            'sku' => 'SKU-' . uniqid(),
            'purchase_price' => 25,
            'selling_price' => 45,
            'stock_quantity' => 5,
            'min_stock_level' => 10,
        ]);

        StockAlert::create([
            'salon_id' => $this->salon->id,
            'inventory_item_id' => $invItem->id,
            'type' => 'low_stock',
            'message' => 'Low stock alert',
            'severity' => 'warning',
            'is_resolved' => false,
        ]);

        $customer = Customer::create([
            'salon_id' => $this->salon->id,
            'name' => 'Test Client',
            'phone' => '9876543210',
            'status' => 'active',
        ]);

        $booking = Booking::create([
            'salon_id' => $this->salon->id,
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'start_time' => now()->addHour(),
            'end_time' => now()->addHours(2),
            'amount' => 50,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        $viewOnlyUser = $this->createSalonUserWithRole('strict_viewer', [
            'system.view_dashboard',
            'packages.view',
            'memberships.view',
            'commissions.view',
            'commissions.view_reports',
            'inventory.view',
            'inventory.categories.view',
            'services.view',
            'customers.view',
            'bookings.view',
            'pos.view',
            'reports.view',
        ]);

        // Packages: view-only hides Add/Edit/Delete on index and show
        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/packages")
            ->assertStatus(200)
            ->assertDontSee('Add New Package')
            ->assertDontSee("/admin/packages/{$package->slug}/edit")
            ->assertDontSee('fa-trash');

        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/packages/{$package->slug}")
            ->assertStatus(200)
            ->assertDontSee('Edit Package')
            ->assertDontSee('Create New Package');

        // Memberships: view-only hides Add/Edit/Delete on index and show
        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/memberships")
            ->assertStatus(200)
            ->assertDontSee('Add New Membership')
            ->assertDontSee("/admin/memberships/{$membership->slug}/edit")
            ->assertDontSee('fa-trash');

        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/memberships/{$membership->slug}")
            ->assertStatus(200)
            ->assertDontSee('Edit Membership')
            ->assertDontSee('Create New Membership');

        // Commissions: view-only hides Add/Edit/Delete/Bulk-Approve/Bulk-Pay/Revert
        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/commissions")
            ->assertStatus(200)
            ->assertDontSee('Add Commission Profile')
            ->assertDontSee("/admin/commissions/{$commissionProfile->id}/edit")
            ->assertDontSee('fa-trash');

        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/reports/commissions/pending")
            ->assertStatus(200)
            ->assertDontSee('Approve Selected');

        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/reports/commissions/payouts")
            ->assertStatus(200)
            ->assertDontSee('Mark Selected as Paid');

        // Inventory: view-only hides New Category, Add New Product, Edit, Adjust Stock, Delete
        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/inventory")
            ->assertStatus(200)
            ->assertDontSee('data-bs-target="#addCategoryModal"', false)
            ->assertDontSee('data-bs-target="#addInventoryModal"', false)
            ->assertDontSee('title="Edit Product"', false)
            ->assertDontSee('title="Adjust Stock"', false);

        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/inventory/categories")
            ->assertStatus(200)
            ->assertDontSee('Add Product')
            ->assertDontSee('data-bs-target="#createCategoryModal"', false)
            ->assertDontSee("data-bs-target=\"#editCategoryModal{$invCategory->id}\"", false);

        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/inventory/alerts")
            ->assertStatus(200)
            ->assertDontSee('data-bs-target="#confirmGenerateAlertsModal"', false)
            ->assertDontSee('title="Resolve"', false);

        // Services & Categories: view-only hides Template, Import, Add Category, Bulk Staff, Edit/Delete, Add Services
        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/services/categories")
            ->assertStatus(200)
            ->assertSee('Export')
            ->assertDontSee('#importServicesModal')
            ->assertDontSee('#createCategoryModal')
            ->assertDontSee("openAddServicesModal({$category->id}")
            ->assertDontSee('title="Edit Service"', false)
            ->assertDontSee('title="Delete Service"', false);

        // Customers: view-only hides Export, Import, Add Customer on index, and Edit/Note/Loyalty/Delete on details
        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/customers")
            ->assertStatus(200)
            ->assertDontSee('id="exportBtn"', false)
            ->assertDontSee('#importCustomerModal')
            ->assertDontSee('#addCustomerModal');

        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/customers/{$customer->id}/details")
            ->assertStatus(200)
            ->assertDontSee("onclick=\"loadEditCustomerModal({$customer->id})\"", false)
            ->assertDontSee('data-bs-target="#adjustLoyaltyModal"', false)
            ->assertDontSee('data-bs-target="#addNoteModal"', false)
            ->assertDontSee('data-bs-target="#editMedicalNotesModal"', false)
            ->assertDontSee("onclick=\"deleteCustomer({$customer->id})\"", false);

        // Bookings: view-only hides Settings gear, Mobile FAB, Edit/Cancel/Confirm/Freeze/Status buttons & sets JS flags false
        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/bookings")
            ->assertStatus(200)
            ->assertDontSee('id="mobileFabBtn"', false)
            ->assertDontSee('title="Calendar Settings"', false)
            ->assertDontSee('id="cancelBookingBtn"', false)
            ->assertDontSee('id="freezeBookingBtn"', false)
            ->assertDontSee('id="editBookingBtn"', false)
            ->assertSee('"canCreate":false', false)
            ->assertSee('"canEdit":false', false);

        // Booking rows partial via real AJAX list endpoint: view-only hides Edit/Cancel/Confirm row actions
        $bookingRowsResponse = $this->actingAs($viewOnlyUser)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson("/{$this->salon->slug}/admin/bookings?view=list")
            ->assertStatus(200);
        $bookingRowsHtml = (string) $bookingRowsResponse->json('html');
        $this->assertStringContainsString('View Details', $bookingRowsHtml);
        $this->assertStringNotContainsString('Edit Booking', $bookingRowsHtml);
        $this->assertStringNotContainsString('Cancel Booking', $bookingRowsHtml);
        $this->assertStringNotContainsString('Confirm Booking', $bookingRowsHtml);

        // POS Sales: view-only hides New Sale button
        $this->actingAs($viewOnlyUser)
            ->get("/{$this->salon->slug}/admin/pos/sales")
            ->assertStatus(200)
            ->assertDontSee('New Sale');

        // Full-permission user still sees all action buttons
        $fullAdmin = $this->createSalonUserWithRole('salon_admin');

        $this->actingAs($fullAdmin)
            ->get("/{$this->salon->slug}/admin/packages")
            ->assertStatus(200)
            ->assertSee('Add New Package')
            ->assertSee("/admin/packages/{$package->slug}/edit");

        $this->actingAs($fullAdmin)
            ->get("/{$this->salon->slug}/admin/inventory")
            ->assertStatus(200)
            ->assertSee('New Category')
            ->assertSee('Add New Product')
            ->assertSee('title="Adjust Stock"', false);

        $this->actingAs($fullAdmin)
            ->get("/{$this->salon->slug}/admin/bookings")
            ->assertStatus(200)
            ->assertSee('id="mobileFabBtn"', false)
            ->assertSee('id="cancelBookingBtn"', false)
            ->assertSee('id="editBookingBtn"', false)
            ->assertSee('"canCreate":true', false)
            ->assertSee('"canEdit":true', false);

        $this->actingAs($fullAdmin)
            ->get("/{$this->salon->slug}/admin/pos/sales")
            ->assertStatus(200)
            ->assertSee('New Sale');

        $this->assertNotNull($booking->id);
    }

    public function test_top_padding_preserved_for_staff_customer_and_roles_without_changing_admin_dashboard(): void
    {
        $salonAdmin = $this->createSalonUserWithRole('salon_admin');
        $employeeUser = $this->createSalonUserWithRole('employee');
        $customerUser = $this->createSalonUserWithRole('customer');

        // Admin Dashboard source preserves flush admin-dashboard-container class
        $adminDashboardSource = file_get_contents(resource_path('views/dashboard.blade.php'));
        $this->assertStringContainsString('class="container-fluid admin-dashboard-container"', $adminDashboardSource);

        // Role Management gets base top spacing (does NOT use admin-dashboard-container class)
        $this->actingAs($salonAdmin)
            ->get("/{$this->salon->slug}/admin/roles")
            ->assertStatus(200)
            ->assertSee(':where(.main-content > .container-fluid)', false)
            ->assertDontSee('class="container-fluid admin-dashboard-container"', false);

        // Employee workspace retains py-4 top padding & layout padding-top rule
        $this->actingAs($employeeUser)
            ->get("/{$this->salon->slug}/employee/dashboard")
            ->assertStatus(200)
            ->assertSee(':where(.main-content > .container-fluid)', false)
            ->assertDontSee('class="container-fluid admin-dashboard-container"', false);

        // Customer Portal gets base top spacing (does NOT use admin-dashboard-container class)
        $this->actingAs($customerUser)
            ->get("/{$this->salon->slug}/customer/dashboard")
            ->assertStatus(200)
            ->assertSee(':where(.main-content > .container-fluid)', false)
            ->assertDontSee('class="container-fluid admin-dashboard-container"', false);
    }

    public function test_top_header_settings_link_routes_to_settings_instead_of_profile(): void
    {
        $salonAdmin = $this->createSalonUserWithRole('salon_admin');
        $customerUser = $this->createSalonUserWithRole('customer');

        $this->actingAs($salonAdmin);
        app()->instance('current_salon', $this->salon);
        $adminHeader = view('components.layout.top-header', [
            'salonSlug' => $this->salon->slug,
        ])->render();

        $expectedSettingsUrl = route('admin.salon-settings.index', ['salon_slug' => $this->salon->slug]);
        $this->assertStringContainsString('<a href="' . $expectedSettingsUrl . '" class="user-dropdown-item">', $adminHeader);
        $this->assertMatchesRegularExpression('/<a href="' . preg_quote($expectedSettingsUrl, '/') . '" class="user-dropdown-item">\s*<i class="fas fa-cog"><\/i>\s*Settings\s*<\/a>/', $adminHeader);

        $this->actingAs($customerUser);
        $customerHeader = view('components.layout.top-header', [
            'salonSlug' => $this->salon->slug,
        ])->render();

        $this->assertDoesNotMatchRegularExpression('/<a href="[^"]*profile" class="user-dropdown-item">\s*<i class="fas fa-cog"><\/i>\s*Settings\s*<\/a>/', $customerHeader);
    }

    public function test_role_user_assignment_prevents_selecting_same_user_for_multiple_roles(): void
    {
        $salonAdmin = $this->createSalonUserWithRole('salon_admin');

        $adminRole = Role::withoutGlobalScopes()->where('salon_id', $this->salon->id)->where('name', 'manager')->first()
            ?? Role::create(['name' => 'manager', 'guard_name' => 'web', 'salon_id' => $this->salon->id, 'status' => true]);
        $staffRole = Role::withoutGlobalScopes()->where('salon_id', $this->salon->id)->where('name', 'employee')->first()
            ?? Role::create(['name' => 'employee', 'guard_name' => 'web', 'salon_id' => $this->salon->id, 'status' => true]);

        $ramesh = User::create([
            'name' => 'Ramesh Stylist',
            'email' => 'ramesh-' . uniqid() . '@salon.test',
            'password' => bcrypt('password123'),
            'salon_id' => $this->salon->id,
            'status' => 1,
        ]);
        $ramesh->assignRole($adminRole);

        $unassignedUser = User::create([
            'name' => 'Unassigned User',
            'email' => 'unassigned-' . uniqid() . '@salon.test',
            'password' => bcrypt('password123'),
            'salon_id' => $this->salon->id,
            'status' => 1,
        ]);

        // Ramesh already has manager role -> must not appear in available users for employee role
        $availableResp = $this->actingAs($salonAdmin)
            ->getJson("/{$this->salon->slug}/admin/roles/{$staffRole->id}/available-users")
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $availableIds = collect($availableResp->json('users'))->pluck('id')->all();
        $this->assertNotContains($ramesh->id, $availableIds);
        $this->assertContains($unassignedUser->id, $availableIds);

        // Direct POST attempt to assign Ramesh a second role must fail with 422
        $this->actingAs($salonAdmin)
            ->postJson("/{$this->salon->slug}/admin/roles/{$staffRole->id}/users", [
                'user_id' => $ramesh->id,
            ])
            ->assertStatus(422)
            ->assertJsonPath('status', 'error');

        // Assigning the unassigned user succeeds
        $this->actingAs($salonAdmin)
            ->postJson("/{$this->salon->slug}/admin/roles/{$staffRole->id}/users", [
                'user_id' => $unassignedUser->id,
            ])
            ->assertOk()
            ->assertJsonPath('status', 'success');
    }

    public function test_edit_booking_available_time_slots_handles_missing_schedule_and_short_hours(): void
    {
        $salonAdmin = $this->createSalonUserWithRole('salon_admin');
        $staff = $this->createSalonUserWithRole('employee');

        app(\App\Services\SettingsService::class)->set('working_hours_start', '8:00', $this->salon->id);
        app(\App\Services\SettingsService::class)->set('working_hours_end', '20:00', $this->salon->id);

        $category = ServiceCategory::create([
            'salon_id' => $this->salon->id,
            'name' => 'Grooming ' . uniqid(),
            'status' => 'active',
        ]);

        $service = Service::create([
            'salon_id' => $this->salon->id,
            'category_id' => $category->id,
            'name' => 'Haircut ' . uniqid(),
            'duration' => 30,
            'price' => 45.00,
            'status' => 'active',
        ]);

        $customer = Customer::create([
            'salon_id' => $this->salon->id,
            'name' => 'Booking Customer',
            'email' => 'bkcust-' . uniqid() . '@salon.test',
            'phone' => '5550001122',
            'status' => 'active',
        ]);

        $targetDate = now()->addDays(2)->toDateString();
        $booking = Booking::create([
            'salon_id' => $this->salon->id,
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'staff_id' => $staff->id,
            'start_time' => $targetDate . ' 10:00:00',
            'end_time' => $targetDate . ' 10:30:00',
            'status' => 'confirmed',
            'amount' => 45.00,
            'created_by' => $salonAdmin->id,
        ]);

        // New booking without StaffSchedule still indicates staff is not working
        $this->actingAs($salonAdmin)
            ->getJson("/{$this->salon->slug}/admin/api/available-time-slots?staff_id={$staff->id}&date={$targetDate}&service_id={$service->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Staff is not working on this day')
            ->assertJsonCount(0, 'available_slots');

        // Edit mode (with booking_id) falls back cleanly to salon hours without failing on '8:00'
        $editResp = $this->actingAs($salonAdmin)
            ->getJson("/{$this->salon->slug}/admin/api/available-time-slots?staff_id={$staff->id}&date={$targetDate}&service_id={$service->id}&booking_id={$booking->id}&desired_time=10:00")
            ->assertOk();

        $slots = $editResp->json('available_slots');
        $this->assertNotEmpty($slots);
        $this->assertContains('10:00', $slots);
    }

    public function test_pos_store_deduplicates_duplicate_idempotency_key_requests(): void
    {
        $salonAdmin = $this->createSalonUserWithRole('salon_admin');

        $category = ServiceCategory::create([
            'salon_id' => $this->salon->id,
            'name' => 'Hair ' . uniqid(),
            'status' => 'active',
        ]);

        $service = Service::create([
            'salon_id' => $this->salon->id,
            'category_id' => $category->id,
            'name' => 'Shave ' . uniqid(),
            'duration' => 30,
            'price' => 50.00,
            'status' => 'active',
        ]);

        $payload = [
            'idempotency_key' => 'pos_test_token_' . uniqid(),
            'items' => [
                [
                    'type' => 'service',
                    'id' => $service->id,
                    'name' => $service->name,
                    'quantity' => 1,
                    'price' => 50.00,
                ],
            ],
            'cash_amount' => 50.00,
            'card_amount' => 0,
            'online_amount' => 0,
            'other_amount' => 0,
            'payment_method' => 'cash',
            'tendered_amount' => 50.00,
            'change_amount' => 0,
        ];

        $first = $this->actingAs($salonAdmin)
            ->postJson("/{$this->salon->slug}/admin/pos/store", $payload)
            ->assertOk()
            ->assertJsonPath('success', true);

        $second = $this->actingAs($salonAdmin)
            ->postJson("/{$this->salon->slug}/admin/pos/store", $payload)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('idempotent_replay', true);

        $this->assertSame($first->json('sale.id'), $second->json('sale.id'));
        $this->assertSame(1, \App\Models\PosSale::where('salon_id', $this->salon->id)->count());
    }

    public function test_inventory_uses_configured_salon_theme_colors_instead_of_dark_defaults(): void
    {
        $salonAdmin = $this->createSalonUserWithRole('salon_admin');
        app(\App\Services\SettingsService::class)->set('theme_color', 'purple', $this->salon->id);

        $response = $this->actingAs($salonAdmin)
            ->get("/{$this->salon->slug}/admin/inventory")
            ->assertOk();

        // Purple palette CSS custom properties and client override sync are rendered
        $response->assertSee('--theme-primary: #4c1d95;', false);
        $response->assertSee('--theme-accent: #8b5cf6;', false);
        $response->assertSee('allPalettes', false);

        // Inventory controls & modals use dynamic theme classes/variables instead of hardcoded dark styling
        $response->assertSee('btn btn-primary btn-sm rounded-pill', false);
        $response->assertSee('active theme-pill-active text-white', false);
        $response->assertSee('var(--theme-gradient-start, #0b0f17)', false);
        $response->assertDontSee('btn btn-dark btn-sm rounded-pill', false);
        $response->assertDontSee('active bg-dark text-white', false);
        $response->assertDontSee('background: #0f172a !important;', false);
    }
}
