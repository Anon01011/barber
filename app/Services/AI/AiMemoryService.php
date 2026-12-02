<?php

namespace App\Services\AI;

use App\Models\Salon;
use App\Models\Booking;
use App\Models\PosSale;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use App\Models\InventoryItem;
use App\Models\StaffAbsence;
use App\Services\SettingsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AiMemoryService
{
    /**
     * Store recent AI interaction in salon memory cache and update self-trained topic weights.
     */
    public function rememberInteraction(Salon $salon, string $query, string $response): void
    {
        $cacheKey = "ai_memory_history_{$salon->id}";
        $history = Cache::get($cacheKey, []);

        // Keep last 12 interactions in memory
        $history[] = [
            'query' => $query,
            'response' => strip_tags($response),
            'timestamp' => now()->toDateTimeString(),
        ];

        if (count($history) > 12) {
            array_shift($history);
        }

        Cache::put($cacheKey, $history, 86400); // 24 hours memory retention

        // Incrementally train topic weights from salon's own queries
        $topicsKey = "ai_learned_topics_{$salon->id}";
        $topics = Cache::get($topicsKey, []);
        $q = strtolower($query);
        foreach (['revenue', 'customer', 'vip', 'staff', 'barber', 'stylist', 'inventory', 'stock', 'cancel', 'no show', 'slow', 'service', 'commission', 'loyalty'] as $kw) {
            if (str_contains($q, $kw)) {
                $topics[$kw] = ($topics[$kw] ?? 0) + 1;
            }
        }
        arsort($topics);
        Cache::put($topicsKey, $topics, 86400 * 7);
    }

    /**
     * Get recent conversation memory for salon.
     */
    public function getMemoryHistory(Salon $salon): array
    {
        return Cache::get("ai_memory_history_{$salon->id}", []);
    }

    /**
     * Self-train on the salon's own historical data (busiest/slowest days, top services, cadence, learned query topics).
     * Cached for 1 hour to guarantee zero lag.
     */
    public function getTrainedProfile(Salon $salon): array
    {
        return Cache::remember("ai_trained_profile_{$salon->id}", 3600, function () use ($salon) {
            $salonId = $salon->id;
            $since = Carbon::now()->subDays(60);

            // Learn busiest & slowest day of week from real bookings
            $dayCounts = DB::table('bookings')
                ->where('salon_id', $salonId)
                ->where('status', '!=', 'cancelled')
                ->where('start_time', '>=', $since)
                ->select(DB::raw('DAYNAME(start_time) as day_name'), DB::raw('COUNT(*) as total'))
                ->groupBy(DB::raw('DAYNAME(start_time)'))
                ->orderByDesc('total')
                ->pluck('total', 'day_name')
                ->toArray();

            $busiestDay = !empty($dayCounts) ? array_key_first($dayCounts) : 'Saturday';
            $slowestDay = !empty($dayCounts) ? array_key_last($dayCounts) : 'Wednesday';

            // Learn top 3 services
            $topServices = DB::table('bookings')
                ->join('services', 'bookings.service_id', '=', 'services.id')
                ->where('bookings.salon_id', $salonId)
                ->where('bookings.status', '!=', 'cancelled')
                ->where('bookings.start_time', '>=', $since)
                ->select('services.name', DB::raw('COUNT(*) as cnt'))
                ->groupBy('services.id', 'services.name')
                ->orderByDesc('cnt')
                ->limit(3)
                ->pluck('cnt', 'name')
                ->toArray();

            return [
                'business_type' => $salon->business_type ?? 'salon',
                'busiest_day' => $busiestDay,
                'slowest_day' => $slowestDay,
                'top_services' => $topServices,
                'learned_topics' => Cache::get("ai_learned_topics_{$salonId}", []),
                'trained_at' => now()->toDateTimeString(),
            ];
        });
    }

    /**
     * Clear cached snapshot & trained profile (called after automations or mutations).
     */
    public function forgetSnapshot(Salon $salon): void
    {
        Cache::forget("ai_db_snapshot_{$salon->id}");
        Cache::forget("ai_trained_profile_{$salon->id}");
    }

    /**
     * Build dynamic real-time database snapshot for salon reasoning (cached 60s for zero-lag responses).
     */
    public function getSalonDatabaseSnapshot(Salon $salon): array
    {
        return Cache::remember("ai_db_snapshot_{$salon->id}", 60, function () use ($salon) {
            return $this->computeSalonDatabaseSnapshot($salon);
        });
    }

    private function computeSalonDatabaseSnapshot(Salon $salon): array
    {
        $salonId = $salon->id;
        $today = Carbon::today();
        $thisMonthStart = Carbon::now()->startOfMonth();
        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // 1. Dynamic Real Revenue
        $todayRevenue = (float) PosSale::where('salon_id', $salonId)
            ->where('payment_status', 'paid')
            ->whereDate('created_at', $today)
            ->sum('total');

        $thisMonthRevenue = (float) PosSale::where('salon_id', $salonId)
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', $thisMonthStart)
            ->sum('total');

        $lastMonthRevenue = (float) PosSale::where('salon_id', $salonId)
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->sum('total');

        // 2. Dynamic Real Customer Stats
        $totalCustomers = Customer::where('salon_id', $salonId)->count();
        $topCustomer = Customer::where('salon_id', $salonId)
            ->orderByDesc('total_spent')
            ->first();

        // 3. Dynamic Real Service Stats
        $topServiceRecord = DB::table('bookings')
            ->where('salon_id', $salonId)
            ->where('status', '!=', 'cancelled')
            ->select('service_id', DB::raw('COUNT(*) as total_bookings'))
            ->groupBy('service_id')
            ->orderByDesc('total_bookings')
            ->first();

        $topService = null;
        if ($topServiceRecord) {
            $topService = Service::where('salon_id', $salonId)->find($topServiceRecord->service_id);
        }

        // 4. Dynamic Real Staff & Absence Stats (Robust role scoping for multi-tenant staff)
        $totalStaff = $this->getActiveStaffCount($salonId);
        $absentTodayStaffCount = StaffAbsence::where('salon_id', $salonId)
            ->whereDate('start_at', '<=', $today)
            ->whereDate('end_at', '>=', $today)
            ->count();

        // 5. Dynamic Real Low Stock Items
        $lowStockItems = InventoryItem::where('salon_id', $salonId)
            ->where('is_active', true)
            ->whereColumn('quantity_in_stock', '<=', 'reorder_level')
            ->get();

        // 6. Dynamic Real Bookings & Cancellation/No-Show Health
        $todayBookingsCount = Booking::where('salon_id', $salonId)
            ->whereDate('start_time', $today)
            ->where('status', '!=', 'cancelled')
            ->count();

        $upcomingBookingsCount = Booking::where('salon_id', $salonId)
            ->where('start_time', '>', now())
            ->where('status', 'confirmed')
            ->count();

        $monthCancellations = Booking::where('salon_id', $salonId)
            ->where('status', 'cancelled')
            ->where('created_at', '>=', $thisMonthStart)
            ->count();

        $monthNoShows = Booking::where('salon_id', $salonId)
            ->where('status', 'no_show')
            ->where('created_at', '>=', $thisMonthStart)
            ->count();

        // 7. Dynamic POS Register, Tips & Average Ticket Size
        $todaySalesCount = PosSale::where('salon_id', $salonId)
            ->where('status', '!=', 'voided')
            ->whereDate('created_at', $today)
            ->count();

        $todayTips = (float) PosSale::where('salon_id', $salonId)
            ->whereDate('created_at', $today)
            ->sum('tip');

        $avgBasketSize = $todaySalesCount > 0 ? round($todayRevenue / $todaySalesCount, 2) : 0;

        // 8. Dynamic Staff Commissions
        $monthCommissions = (float) DB::table('staff_commissions')
            ->where('salon_id', $salonId)
            ->where('created_at', '>=', $thisMonthStart)
            ->sum('commission_amount');

        // 9. Inventory Asset Valuation & Dead Stock Metrics
        $totalStockValuation = (float) InventoryItem::where('salon_id', $salonId)
            ->where('is_active', true)
            ->sum(DB::raw('quantity_in_stock * COALESCE(purchase_price, selling_price, 0)'));

        // 10. Memberships & Package Balances
        $activeMemberships = DB::table('customer_memberships')
            ->where('salon_id', $salonId)
            ->where('is_active', true)
            ->count();

        $activePackageBalances = DB::table('customer_package_balances')
            ->where('salon_id', $salonId)
            ->where('quantity_remaining', '>', 0)
            ->count();

        // 11. Real Revenue Breakdown (Service vs Retail Products)
        $monthServiceRevenue = (float) DB::table('pos_sale_items')
            ->join('pos_sales', 'pos_sale_items.sale_id', '=', 'pos_sales.id')
            ->where('pos_sale_items.salon_id', $salonId)
            ->where('pos_sales.created_at', '>=', $thisMonthStart)
            ->where('pos_sales.status', '!=', 'voided')
            ->where(function ($q) {
                $q->where('pos_sale_items.item_type', 'App\\Models\\Service')
                  ->orWhere('pos_sale_items.item_type', 'service')
                  ->orWhereNotNull('pos_sale_items.service_id');
            })
            ->sum('pos_sale_items.total');

        $monthRetailRevenue = (float) DB::table('pos_sale_items')
            ->join('pos_sales', 'pos_sale_items.sale_id', '=', 'pos_sales.id')
            ->where('pos_sale_items.salon_id', $salonId)
            ->where('pos_sales.created_at', '>=', $thisMonthStart)
            ->where('pos_sales.status', '!=', 'voided')
            ->where(function ($q) {
                $q->where('pos_sale_items.item_type', 'App\\Models\\InventoryItem')
                  ->orWhere('pos_sale_items.item_type', 'product')
                  ->orWhereNotNull('pos_sale_items.item_id');
            })
            ->sum('pos_sale_items.total');

        // 12. Hourly Appointment Density Distribution (Peak vs Slow Hours)
        $hourlyDistribution = DB::table('bookings')
            ->where('salon_id', $salonId)
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '>=', Carbon::now()->subDays(14))
            ->select(DB::raw('HOUR(start_time) as booking_hour'), DB::raw('COUNT(*) as total_appointments'))
            ->groupBy(DB::raw('HOUR(start_time)'))
            ->orderBy('total_appointments', 'desc')
            ->get()
            ->pluck('total_appointments', 'booking_hour')
            ->toArray();

        // 13. Tenant Settings & Policies (Opening hours, cancellation window, contact)
        $settings = app(SettingsService::class);
        $workingHoursStart = $settings->get('working_hours_start', '08:00', $salonId);
        $workingHoursEnd = $settings->get('working_hours_end', '20:00', $salonId);
        $cancellationHours = (int) $settings->get('cancellation_hours', 24, $salonId);
        $cancellationPolicy = (string) $settings->get('cancellation_policy', '', $salonId);

        return [
            'today_revenue' => $todayRevenue,
            'this_month_revenue' => $thisMonthRevenue,
            'last_month_revenue' => $lastMonthRevenue,
            'month_service_revenue' => $monthServiceRevenue,
            'month_retail_revenue' => $monthRetailRevenue,
            'total_customers' => $totalCustomers,
            'top_customer' => $topCustomer ? [
                'name' => $topCustomer->name,
                'total_spent' => (float) $topCustomer->total_spent,
                'phone' => $topCustomer->phone,
            ] : null,
            'top_service' => $topService ? [
                'name' => $topService->name,
                'bookings' => $topServiceRecord->total_bookings,
                'price' => (float) $topService->price,
            ] : null,
            'total_staff' => $totalStaff,
            'absent_staff_today' => $absentTodayStaffCount,
            'low_stock_count' => count($lowStockItems),
            'low_stock_items' => $lowStockItems->pluck('name')->toArray(),
            'today_bookings' => $todayBookingsCount,
            'upcoming_bookings' => $upcomingBookingsCount,
            'month_cancellations' => $monthCancellations,
            'month_no_shows' => $monthNoShows,
            'today_sales_count' => $todaySalesCount,
            'today_tips' => $todayTips,
            'avg_basket_size' => $avgBasketSize,
            'month_commissions' => $monthCommissions,
            'total_stock_valuation' => round($totalStockValuation, 2),
            'active_memberships' => $activeMemberships,
            'active_package_balances' => $activePackageBalances,
            'hourly_distribution' => $hourlyDistribution,
            'working_hours_start' => $workingHoursStart,
            'working_hours_end' => $workingHoursEnd,
            'cancellation_hours' => $cancellationHours,
            'cancellation_policy' => $cancellationPolicy,
        ];
    }

    /**
     * Get count of active staff members across roles safely without crashing on missing role definitions.
     */
    public function getActiveStaffCount(int $salonId): int
    {
        return User::where('salon_id', $salonId)
            ->where(function ($q) {
                $q->whereHas('roles', function ($r) {
                    $r->whereIn('name', ['employee', 'staff', 'stylist', 'barber', 'receptionist', 'manager', 'pos_staff', 'inventory_staff']);
                })->orWhereDoesntHave('roles', function ($r) {
                    $r->whereIn('name', ['customer', 'super_admin']);
                });
            })
            ->count();
    }

    /**
     * Get collection of active staff members for scheduling and availability checks.
     */
    public function getActiveStaffMembers(int $salonId)
    {
        return User::where('salon_id', $salonId)
            ->where(function ($q) {
                $q->whereHas('roles', function ($r) {
                    $r->whereIn('name', ['employee', 'staff', 'stylist', 'barber', 'receptionist', 'manager', 'pos_staff', 'inventory_staff']);
                })->orWhereDoesntHave('roles', function ($r) {
                    $r->whereIn('name', ['customer', 'super_admin']);
                });
            })
            ->get();
    }
}
