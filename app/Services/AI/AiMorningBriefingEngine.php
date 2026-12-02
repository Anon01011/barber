<?php

namespace App\Services\AI;

use App\Models\Salon;
use App\Models\User;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\InventoryItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AiMorningBriefingEngine
{
    /**
     * Alias for shift briefing generation.
     */
    public function generateShiftBriefing(Salon $salon, ?User $staff = null, ?string $date = null): array
    {
        $staff = $staff ?: (auth()->user() ?: User::where('salon_id', $salon->id)->first());
        if (!$staff) {
            return [
                'status' => 'info',
                'message' => 'No active staff member found for shift briefing.',
            ];
        }
        return $this->generateStaffBriefing($salon, $staff, $date);
    }

    /**
     * Generate personalized 60-second shift briefing for a staff member / stylist / barber.
     */
    public function generateStaffBriefing(Salon $salon, User $staff, ?string $date = null): array
    {
        $targetDate = $date ? Carbon::parse($date) : Carbon::today();
        $startOfDay = $targetDate->copy()->startOfDay();
        $endOfDay = $targetDate->copy()->endOfDay();
        $monthStart = Carbon::now()->startOfMonth();

        // 1. Staff's Scheduled Bookings Today
        $todayBookings = Booking::with(['customer', 'service'])
            ->where('salon_id', $salon->id)
            ->where('staff_id', $staff->id)
            ->whereBetween('start_time', [$startOfDay, $endOfDay])
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_time', 'asc')
            ->get();

        $bookingCount = $todayBookings->count();
        $estimatedWorkMinutes = $todayBookings->sum(function ($b) {
            return $b->service->duration ?? 30;
        });

        // 8-hour shift standard calculation (480 mins)
        $capacityPct = min(100, (int) round(($estimatedWorkMinutes / 480) * 100));

        // 2. VIP Clients arriving today
        $vipArrivals = [];
        foreach ($todayBookings as $b) {
            if ($b->customer) {
                $spend = (float) ($b->customer->total_spent ?? 0);
                $isVip = $spend >= 150 || Customer::where('salon_id', $salon->id)->orderByDesc('total_spent')->take(5)->pluck('id')->contains($b->customer->id);
                if ($isVip) {
                    $vipArrivals[] = [
                        'customer_name' => $b->customer->name,
                        'time' => Carbon::parse($b->start_time)->format('g:i A'),
                        'service' => $b->service->name ?? 'Service',
                        'lifetime_spent' => format_currency($spend),
                        'notes' => $b->customer->notes ?: 'Loyal VIP client. Prefers attentive consultation.',
                    ];
                }
            }
        }

        // 3. Month-to-date Staff Commissions & Targets
        $monthCommission = (float) DB::table('staff_commissions')
            ->where('salon_id', $salon->id)
            ->where('staff_id', $staff->id)
            ->where('created_at', '>=', $monthStart)
            ->sum('commission_amount');

        // Dynamic bonus tiers (e.g. 250, 500, 1000)
        $nextTier = 250.0;
        if ($monthCommission >= 250) {
            $nextTier = 500.0;
        }
        if ($monthCommission >= 500) {
            $nextTier = 1000.0;
        }
        if ($monthCommission >= 1000) {
            $nextTier = 2000.0;
        }
        $gapToTier = max(0, $nextTier - $monthCommission);

        // 4. Recommended Retail Upsell Item for Today
        $topRetailItem = InventoryItem::where('salon_id', $salon->id)
            ->where('is_active', true)
            ->where('quantity_in_stock', '>', 1)
            ->orderByDesc('selling_price')
            ->first();

        $retailRecommendation = $topRetailItem ? [
            'name' => $topRetailItem->name,
            'price' => format_currency($topRetailItem->selling_price),
            'talk_track' => "Recommend {$topRetailItem->name} for aftercare during final checkout."
        ] : null;

        // 5. Stylist 60-Second Briefing Speech/Text
        $isToday = $targetDate->isToday();
        $dateWord = $isToday ? 'today' : "for {$targetDate->format('M d')}";
        $greetingWord = $isToday ? "Good morning, {$staff->name}!" : "Shift briefing for {$staff->name} ({$targetDate->format('M d, Y')}):";

        $briefingText = "{$greetingWord} ";
        if ($bookingCount > 0) {
            $briefingText .= "You have {$bookingCount} appointments scheduled {$dateWord} ({$capacityPct}% shift capacity). ";
        } else {
            $briefingText .= "You currently have an open schedule {$dateWord}—great opportunity for walk-in clients! ";
        }

        if (!empty($vipArrivals)) {
            $vipNames = implode(', ', array_map(function ($v) {
                return $v['customer_name'] . ' at ' . $v['time'];
            }, $vipArrivals));
            $briefingText .= "VIP clients arriving {$dateWord}: {$vipNames}. ";
        }

        if ($gapToTier > 0) {
            $briefingText .= "You are only " . format_currency($gapToTier) . " away from your next commission bonus tier! ";
        }

        if ($retailRecommendation) {
            $briefingText .= "Today's featured retail upsell: {$retailRecommendation['name']} ({$retailRecommendation['price']}).";
        }

        return [
            'staff_name' => $staff->name,
            'date' => $targetDate->format('M d, Y'),
            'appointments_count' => $bookingCount,
            'capacity_percentage' => $capacityPct,
            'appointments' => $todayBookings->map(function ($b) {
                return [
                    'id' => $b->id,
                    'customer_name' => $b->customer->name ?? ($b->guest_name ?? 'Client'),
                    'service_name' => $b->service->name ?? 'Appointment',
                    'time' => Carbon::parse($b->start_time)->format('g:i A'),
                    'duration' => ($b->service->duration ?? 30) . ' mins',
                ];
            })->toArray(),
            'vip_arrivals' => $vipArrivals,
            'month_commission' => format_currency($monthCommission),
            'commission_gap_to_next_tier' => format_currency($gapToTier),
            'featured_retail_upsell' => $retailRecommendation,
            'audio_text_briefing' => $briefingText,
        ];
    }
}
