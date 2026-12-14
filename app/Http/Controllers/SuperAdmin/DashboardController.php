<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Salon;
use App\Models\User;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\SaasPayment;
use App\Models\Booking;
use App\Models\Rating;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Clear all cached Super Admin dashboard metrics when billing or tenant state changes.
     */
    public static function clearCache(): void
    {
        foreach ([
            'saas_dashboard_stats',
            'saas_dashboard_recent_salons',
            'saas_dashboard_expiring_subs',
            'saas_dashboard_recent_payments',
            'saas_dashboard_revenue_trend',
            'saas_dashboard_activity_feed',
            'saas_dashboard_daily_bookings',
            'saas_dashboard_metrics_extra',
        ] as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Base query for collected positive SaaS subscription payments.
     */
    protected function completedPaidPaymentsQuery()
    {
        return SaasPayment::whereIn('saas_payments.status', ['completed', 'paid', 'succeeded'])
            ->where('saas_payments.amount', '>', 0);
    }

    /**
     * Build the 12-month revenue trend array keyed chronologically from 11 months ago to current month.
     */
    protected function buildRevenueTrend($now): array
    {
        $last12Months = $now->copy()->subMonths(11)->startOfMonth();

        $payments = $this->completedPaidPaymentsQuery()
            ->whereRaw('COALESCE(paid_at, created_at) >= ?', [$last12Months])
            ->get(['amount', 'paid_at', 'created_at']);

        $monthlyTotals = [];
        foreach ($payments as $payment) {
            $effectiveDate = Carbon::parse($payment->paid_at ?? $payment->created_at);
            $monthKey = $effectiveDate->format('Y-m');
            $monthlyTotals[$monthKey] = ($monthlyTotals[$monthKey] ?? 0) + (float) $payment->amount;
        }

        $trend = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $key = $month->format('Y-m');
            $trend[] = [
                'month' => $month->format('M Y'),
                'revenue' => round((float) ($monthlyTotals[$key] ?? 0), 2),
            ];
        }

        return $trend;
    }

    public function index()
    {
        try {
            // Cache duration: 60 minutes for stats, 2 hours for expensive system stats
            $cacheTime = 60 * 60; // 60 minutes in seconds
            $systemCacheTime = 120 * 60; // 120 minutes in seconds
            $now = now();

            // Basic Stats - Cached for 60 minutes
            $stats = Cache::remember('saas_dashboard_stats', $cacheTime, function () use ($now) {
                $totalSalons = Salon::count();
                $activeSalons = Salon::active()->count();
                $newSalonsThisMonth = Salon::whereYear('created_at', $now->year)
                    ->whereMonth('created_at', $now->month)
                    ->count();

                // Active Recurring Revenue (exclude expired and currently active free-trial subscriptions)
                $mrr = (float) Subscription::where('subscriptions.status', 'active')
                    ->where(function ($q) use ($now) {
                        $q->whereNull('subscriptions.ends_at')
                            ->orWhere('subscriptions.ends_at', '>', $now);
                    })
                    ->where(function ($q) use ($now) {
                        $q->whereNull('subscriptions.trial_ends_at')
                            ->orWhere('subscriptions.trial_ends_at', '<=', $now);
                    })
                    ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
                    ->sum('plans.price');

                $arr = $mrr * 12;

                $pendingPayments = SaasPayment::where('status', 'pending')->count();
                $pendingAmount = (float) SaasPayment::where('status', 'pending')->sum('amount');

                $monthStart = $now->copy()->startOfMonth();
                $monthEnd = $now->copy()->endOfMonth();
                $lastMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
                $lastMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();

                $thisMonthRevenue = (float) $this->completedPaidPaymentsQuery()
                    ->whereRaw('COALESCE(paid_at, created_at) BETWEEN ? AND ?', [$monthStart, $monthEnd])
                    ->sum('amount');

                $lastMonthRevenue = (float) $this->completedPaidPaymentsQuery()
                    ->whereRaw('COALESCE(paid_at, created_at) BETWEEN ? AND ?', [$lastMonthStart, $lastMonthEnd])
                    ->sum('amount');

                $totalRevenue = (float) $this->completedPaidPaymentsQuery()->sum('amount');

                return [
                    'total_salons' => $totalSalons,
                    'active_salons' => $activeSalons,
                    'total_revenue' => $totalRevenue,
                    'new_salons_this_month' => $newSalonsThisMonth,
                    'mrr' => $mrr,
                    'arr' => $arr,
                    'growth_rate' => 0,
                    'churn_rate' => 0,
                    'trial_subscriptions' => Subscription::where('status', 'active')
                        ->whereNotNull('trial_ends_at')
                        ->where('trial_ends_at', '>', $now)
                        ->count(),
                    'pending_payments' => $pendingPayments,
                    'pending_amount' => $pendingAmount,
                    'this_month_revenue' => $thisMonthRevenue,
                    'last_month_revenue' => $lastMonthRevenue,
                    'forecasted_revenue' => max($mrr, $thisMonthRevenue),
                ];
            });

            // Recent Data - Cached for 60 minutes
            $recent_salons = Cache::remember('saas_dashboard_recent_salons', $cacheTime, function () {
                return Salon::with('owner')->latest()->take(5)->get();
            });

            $expiring_subscriptions = Cache::remember('saas_dashboard_expiring_subs', $cacheTime, function () use ($now) {
                return Subscription::with(['salon', 'plan'])
                    ->where('status', 'active')
                    ->where('ends_at', '>', $now)
                    ->where('ends_at', '<=', $now->copy()->addDays(7))
                    ->take(10)
                    ->get();
            });

            $recent_payments = Cache::remember('saas_dashboard_recent_payments', $cacheTime, function () {
                return SaasPayment::with(['salon', 'subscription.plan'])
                    ->latest()
                    ->take(5)
                    ->get();
            });

            // Revenue Trend - Cached for 60 minutes (DB-agnostic date attribution via COALESCE(paid_at, created_at))
            $revenueTrend = Cache::remember('saas_dashboard_revenue_trend', $cacheTime, function () use ($now) {
                return $this->buildRevenueTrend($now);
            });

            // System Health - Cached for 2 hours (expensive operations)
            $systemHealth = Cache::remember('saas_dashboard_system_health', $systemCacheTime, function () {
                return [
                    'db_connection' => true,
                    'storage_writable' => is_writable(storage_path()),
                    'php_version' => PHP_VERSION,
                    'laravel_version' => app()->version(),
                    'queue_status' => $this->checkQueueStatus(),
                    'storage_usage' => $this->getStorageUsage(),
                ];
            });

            // Activity Feed - Cached for 30 minutes
            $activityFeed = Cache::remember('saas_dashboard_activity_feed', 30 * 60, function () {
                return \App\Models\SuperAdminAuditLog::with(['admin', 'salon'])
                    ->latest()
                    ->take(10)
                    ->get();
            });

            // Daily Bookings - Cached for 60 minutes (global across salons)
            $dailyBookings = Cache::remember('saas_dashboard_daily_bookings', $cacheTime, function () use ($now) {
                return Booking::withoutGlobalScopes()
                    ->where('created_at', '>=', $now->copy()->subDay())
                    ->count();
            });

            // Real Subscription, Market, Sentiment & Operations Metrics (Cached 60 min)
            $extraMetrics = Cache::remember('saas_dashboard_metrics_extra', $cacheTime, function () use ($now, $stats) {
                $monthStart = $now->copy()->startOfMonth();
                $monthEnd = $now->copy()->endOfMonth();
                $lastMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
                $lastMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();

                $paidSubsCount = Subscription::where('status', 'active')
                    ->where(function ($q) use ($now) {
                        $q->whereNull('ends_at')->orWhere('ends_at', '>', $now);
                    })
                    ->where(function ($q) use ($now) {
                        $q->whereNull('trial_ends_at')->orWhere('trial_ends_at', '<=', $now);
                    })
                    ->count();

                $trialSubsCount = Subscription::where('status', 'active')
                    ->where(function ($q) use ($now) {
                        $q->whereNull('ends_at')->orWhere('ends_at', '>', $now);
                    })
                    ->whereNotNull('trial_ends_at')
                    ->where('trial_ends_at', '>', $now)
                    ->count();

                $expiringSoonCount = Subscription::where('status', 'active')
                    ->where('ends_at', '>', $now)
                    ->where('ends_at', '<=', $now->copy()->addDays(7))
                    ->count();

                $subscriptionHealth = [
                    'trial' => $trialSubsCount,
                    'paid' => $paidSubsCount,
                    'expiring_soon' => $expiringSoonCount,
                ];

                // Trial conversion (last 90 days)
                $ninetyDaysAgo = $now->copy()->subDays(90);
                $trialSalons90d = Subscription::where('created_at', '>=', $ninetyDaysAgo)
                    ->whereNotNull('trial_ends_at')
                    ->distinct('salon_id')
                    ->pluck('salon_id');
                $trialCount90d = $trialSalons90d->count();
                $convertedTrials = 0;
                if ($trialCount90d > 0) {
                    $convertedTrials = $this->completedPaidPaymentsQuery()
                        ->whereIn('salon_id', $trialSalons90d)
                        ->distinct('salon_id')
                        ->count('salon_id');
                }
                $trialConversionRate = $trialCount90d > 0 ? round(($convertedTrials / $trialCount90d) * 100, 1) : 0;

                // LTV & ARPU
                $payingSalonsCount = $this->completedPaidPaymentsQuery()->distinct('salon_id')->count('salon_id');
                $ltv = $payingSalonsCount > 0
                    ? round(((float) ($stats['total_revenue'] ?? 0)) / $payingSalonsCount, 2)
                    : 0;
                $activeSalonsCount = (int) ($stats['active_salons'] ?? 0);
                $arpu = $activeSalonsCount > 0 ? round(((float) ($stats['mrr'] ?? 0)) / $activeSalonsCount, 2) : 0;

                // MoM revenue growth
                $thisMonthRev = (float) ($stats['this_month_revenue'] ?? 0);
                $lastMonthRev = (float) ($stats['last_month_revenue'] ?? 0);
                if ($lastMonthRev > 0) {
                    $momGrowth = round((($thisMonthRev - $lastMonthRev) / $lastMonthRev) * 100, 1);
                } elseif ($thisMonthRev > 0) {
                    $momGrowth = 100.0;
                } else {
                    $momGrowth = 0.0;
                }

                // Plan distribution (active subscriptions by plan)
                $planDistribution = Subscription::where('subscriptions.status', 'active')
                    ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
                    ->select('plans.name', DB::raw('COUNT(subscriptions.id) as count'))
                    ->groupBy('plans.id', 'plans.name')
                    ->orderByDesc('count')
                    ->get()
                    ->map(fn ($row) => ['name' => $row->name, 'count' => (int) $row->count])
                    ->values()
                    ->all();

                // Revenue by plan (from completed positive SaasPayments)
                $revenueByPlan = $this->completedPaidPaymentsQuery()
                    ->join('subscriptions', 'saas_payments.subscription_id', '=', 'subscriptions.id')
                    ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
                    ->select('plans.name', DB::raw('SUM(saas_payments.amount) as total_revenue'))
                    ->groupBy('plans.id', 'plans.name')
                    ->orderByDesc('total_revenue')
                    ->get();

                // Top growing plans (last 30 days)
                $topGrowingPlans = Subscription::where('subscriptions.created_at', '>=', $now->copy()->subDays(30))
                    ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
                    ->select('plans.name', DB::raw('COUNT(subscriptions.id) as new_subs'))
                    ->groupBy('plans.id', 'plans.name')
                    ->orderByDesc('new_subs')
                    ->take(5)
                    ->get();

                // Salon status stats & MoM growth
                $activeStatusCount = Salon::where('is_active', true)->count();
                $pendingStatusCount = Salon::where('is_active', false)->where('subscription_status', 'pending')->count();
                $inactiveStatusCount = Salon::where('is_active', false)->where('subscription_status', '!=', 'pending')->count();
                $salonStatusStats = [
                    'active' => $activeStatusCount,
                    'pending' => $pendingStatusCount,
                    'inactive' => $inactiveStatusCount,
                ];

                $thisMonthSalons = Salon::whereBetween('created_at', [$monthStart, $monthEnd])->count();
                $lastMonthSalons = Salon::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
                $momSalonGrowth = $lastMonthSalons > 0
                    ? round((($thisMonthSalons - $lastMonthSalons) / $lastMonthSalons) * 100, 1)
                    : ($thisMonthSalons > 0 ? 100.0 : 0.0);

                // Top active salons (7d bookings) & power users (30d bookings)
                $sevenDaysAgo = $now->copy()->subDays(7);
                $thirtyDaysAgo = $now->copy()->subDays(30);

                $topActiveSalonsWeekly = Salon::select('salons.id', 'salons.name', 'salons.slug')
                    ->join('bookings', 'salons.id', '=', 'bookings.salon_id')
                    ->where('bookings.created_at', '>=', $sevenDaysAgo)
                    ->selectRaw('COUNT(bookings.id) as booking_count')
                    ->groupBy('salons.id', 'salons.name', 'salons.slug')
                    ->orderByDesc('booking_count')
                    ->take(5)
                    ->get();

                $powerUsers = Salon::select('salons.id', 'salons.name', 'salons.slug')
                    ->join('bookings', 'salons.id', '=', 'bookings.salon_id')
                    ->where('bookings.created_at', '>=', $thirtyDaysAgo)
                    ->selectRaw('COUNT(bookings.id) as booking_count')
                    ->groupBy('salons.id', 'salons.name', 'salons.slug')
                    ->orderByDesc('booking_count')
                    ->take(5)
                    ->get();

                // Expiring trials (7d)
                $expiringTrials = Subscription::with('salon')
                    ->where('status', 'active')
                    ->whereNotNull('trial_ends_at')
                    ->where('trial_ends_at', '>', $now)
                    ->where('trial_ends_at', '<=', $now->copy()->addDays(7))
                    ->orderBy('trial_ends_at')
                    ->take(5)
                    ->get();

                // Active salons with zero bookings in last 7 days
                $recentActiveSalonIds = Booking::withoutGlobalScopes()
                    ->where('created_at', '>=', $sevenDaysAgo)
                    ->distinct()
                    ->pluck('salon_id');
                $atRiskSalons = Salon::where('is_active', true)
                    ->whereNotIn('id', $recentActiveSalonIds)
                    ->take(5)
                    ->get();

                // Platform sentiment across ratings & reviews tables
                $ratingsCount = Rating::withoutGlobalScopes()->count();
                $ratingsSum = (float) Rating::withoutGlobalScopes()->sum('rating');
                $reviewsCount = Review::withoutGlobalScopes()->count();
                $reviewsSum = (float) Review::withoutGlobalScopes()->sum('rating');
                $totalReviews = $ratingsCount + $reviewsCount;
                $avgRating = $totalReviews > 0 ? round(($ratingsSum + $reviewsSum) / $totalReviews, 1) : 0;

                $lowRatingSalonIds = Rating::withoutGlobalScopes()
                    ->select('salon_id')
                    ->groupBy('salon_id')
                    ->havingRaw('AVG(rating) < 3.0')
                    ->pluck('salon_id');
                $lowRatingSalons = $lowRatingSalonIds->isNotEmpty()
                    ? Salon::whereIn('id', $lowRatingSalonIds)->take(5)->get()
                    : collect([]);

                $activeSessionsCount = 0;
                if (Schema::hasTable('sessions')) {
                    $activeSessionsCount = DB::table('sessions')
                        ->where('last_activity', '>=', $now->copy()->subHours(2)->timestamp)
                        ->count();
                }

                return compact(
                    'planDistribution',
                    'revenueByPlan',
                    'subscriptionHealth',
                    'trialConversionRate',
                    'ltv',
                    'atRiskSalons',
                    'avgRating',
                    'totalReviews',
                    'powerUsers',
                    'salonStatusStats',
                    'topActiveSalonsWeekly',
                    'arpu',
                    'momGrowth',
                    'topGrowingPlans',
                    'thisMonthSalons',
                    'momSalonGrowth',
                    'expiringTrials',
                    'lowRatingSalons',
                    'activeSessionsCount'
                );
            });

            $salonGrowth = collect([]);
            $topSalonsByRevenue = collect([]);
            $topSalonsByActivity = collect([]);
            extract($extraMetrics);

            // Live system metrics from SystemHealthService
            $healthService = app(\App\Services\SystemHealthService::class);
            $healthData = $healthService->getMetrics();
            $dbTableSizes = $healthService->getTableBreakdown(5);

            $queueStats = $healthData['queue'];
            $logStats = [
                'size' => $healthData['logs']['size_mb'],
                'errors' => $healthData['logs']['error_count'],
            ];
            $dbPerformance = [
                'connections' => $healthData['database']['connections'],
                'uptime' => $healthData['database']['uptime_hours'] * 3600,
                'queries' => $healthData['database']['queries_count'],
                'size_mb' => $healthData['database']['total_size_mb'],
            ];
            $storageBreakdown = [
                'uploads' => $healthData['storage']['uploads_mb'],
                'logs' => $healthData['storage']['logs_mb'],
                'cache' => $healthData['storage']['cache_mb'],
                'backups' => $healthData['storage']['backups_mb'],
            ];

            return view('super-admin.dashboard', compact(
                'stats',
                'recent_salons',
                'expiring_subscriptions',
                'recent_payments',
                'revenueTrend',
                'systemHealth',
                'activityFeed',
                'dailyBookings',
                'salonGrowth',
                'planDistribution',
                'revenueByPlan',
                'topSalonsByRevenue',
                'topSalonsByActivity',
                'subscriptionHealth',
                'trialConversionRate',
                'ltv',
                'atRiskSalons',
                'avgRating',
                'totalReviews',
                'powerUsers',
                'salonStatusStats',
                'topActiveSalonsWeekly',
                'arpu',
                'momGrowth',
                'topGrowingPlans',
                'thisMonthSalons',
                'momSalonGrowth',
                'expiringTrials',
                'lowRatingSalons',
                'activeSessionsCount',
                'dbTableSizes',
                'queueStats',
                'logStats',
                'dbPerformance',
                'storageBreakdown'
            ));
        } catch (\Exception $e) {
            \Log::error("Dashboard Error (Metadata Lock?): " . $e->getMessage());
            $fallbackTrend = [];
            for ($i = 11; $i >= 0; $i--) {
                $fallbackTrend[] = [
                    'month' => now()->subMonths($i)->format('M Y'),
                    'revenue' => 0,
                ];
            }

            return view('super-admin.dashboard', [
                'stats' => [
                    'total_revenue' => 0,
                    'this_month_revenue' => 0,
                    'mrr' => 0,
                    'arr' => 0,
                    'forecasted_revenue' => 0,
                    'pending_payments' => 0,
                    'pending_amount' => 0,
                ],
                'recent_salons' => collect([]),
                'expiring_subscriptions' => collect([]),
                'recent_payments' => collect([]),
                'revenueTrend' => $fallbackTrend,
                'salonGrowth' => collect([]),
                'planDistribution' => [],
                'revenueByPlan' => collect([]),
                'systemHealth' => [
                    'storage_usage' => ['percentage' => 0]
                ],
                'topSalonsByRevenue' => collect([]),
                'topSalonsByActivity' => collect([]),
                'activityFeed' => collect([]),
                'subscriptionHealth' => ['trial' => 0, 'paid' => 0, 'expiring_soon' => 0],
                'trialConversionRate' => 0,
                'ltv' => 0,
                'atRiskSalons' => collect([]),
                'avgRating' => 0,
                'totalReviews' => 0,
                'powerUsers' => collect([]),
                'dailyBookings' => 0,
                'salonStatusStats' => ['active' => 0, 'pending' => 0, 'inactive' => 0],
                'topActiveSalonsWeekly' => collect([]),
                'arpu' => 0,
                'momGrowth' => 0,
                'topGrowingPlans' => collect([]),
                'thisMonthSalons' => 0,
                'momSalonGrowth' => 0,
                'expiringTrials' => collect([]),
                'lowRatingSalons' => collect([]),
                'activeSessionsCount' => 0,
                'dbTableSizes' => collect([]),
                'queueStats' => ['pending' => 0, 'failed' => 0],
                'logStats' => ['size' => 0, 'errors' => 0],
                'dbPerformance' => ['connections' => 0, 'uptime' => 0, 'queries' => 0],
                'storageBreakdown' => ['uploads' => 0, 'logs' => 0, 'cache' => 0],
                'error' => 'Dashboard data is temporarily unavailable due to database maintenance.'
            ]);
        }
    }

    private function getDirSize($directory)
    {
        return 0; // Temporarily disabled to restore service
    }

    private function checkQueueStatus()
    {
        try {
            // Simple check if we can connect to the queue driver
            \DB::connection()->getPdo();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function getStorageUsage()
    {
        try {
            $total = disk_total_space(base_path());
            $free = disk_free_space(base_path());
            $used = $total - $free;
            return [
                'used' => round($used / (1024 * 1024 * 1024), 2), // GB
                'total' => round($total / (1024 * 1024 * 1024), 2), // GB
                'percentage' => round(($used / $total) * 100, 1)
            ];
        } catch (\Exception $e) {
            return ['used' => 0, 'total' => 0, 'percentage' => 0];
        }
    }

    private function getLastLines($filePath, $lines = 500)
    {
        try {
            if (!file_exists($filePath) || !is_readable($filePath)) {
                return '';
            }

            $file = new \SplFileObject($filePath, 'r');
            $file->seek(PHP_INT_MAX);
            $totalLines = $file->key();

            // Calculate starting line
            $startLine = max(0, $totalLines - $lines);

            $result = [];
            $file->seek($startLine);

            while (!$file->eof()) {
                $line = $file->current();
                if ($line !== false) {
                    $result[] = $line;
                }
                $file->next();
            }

            return implode('', $result);
        } catch (\Exception $e) {
            return '';
        }
    }
}
