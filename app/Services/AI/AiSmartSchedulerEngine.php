<?php

namespace App\Services\AI;

use App\Models\Salon;
use App\Models\User;
use App\Models\Service;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AiSmartSchedulerEngine
{
    public function recommendBalancedSlots(Salon $salon): array
    {
        $firstService = Service::where('salon_id', $salon->id)->first();
        if (!$firstService) {
            return [
                'status' => 'info',
                'message' => 'No active services available for load balancing analysis.',
            ];
        }

        $res = $this->recommendSlots($salon, $firstService->id);
        if (isset($res['error'])) {
            return [
                'status' => 'info',
                'message' => $res['error'],
            ];
        }

        $topStaffName = is_array($res['recommended_staff'] ?? null)
            ? ($res['recommended_staff']['name'] ?? 'Staff')
            : (is_string($res['recommended_staff'] ?? null) ? $res['recommended_staff'] : ($res['top_recommendation']['staff_name'] ?? 'Staff'));

        return [
            'status' => 'success',
            'message' => 'AI Schedule Rebalancer: Recommended load-balanced slot assignment for ' . $topStaffName . ' on ' . ($res['target_date'] ?? 'tomorrow') . '.',
            'details' => $res,
        ];
    }

    /**
     * AI Recommender: Find optimal staff member and time slot recommendations for a customer and service.
     */
    public function recommendSlots(Salon $salon, int $serviceId = 0, ?int $customerId = null, ?string $preferredDate = null): array
    {
        $targetDate = $preferredDate ? Carbon::parse($preferredDate) : Carbon::tomorrow();
        $service = Service::where('salon_id', $salon->id)->find($serviceId);

        if (!$service) {
            return ['error' => 'Service not found for this salon.'];
        }

        $durationMinutes = (int) ($service->duration ?? 30);

        // Fetch active salon staff across employee, staff, and stylist roles
        $staffMembers = User::where('salon_id', $salon->id)
            ->where(function ($q) {
                $q->whereHas('roles', function ($r) {
                    $r->whereIn('name', ['employee', 'staff', 'stylist', 'barber']);
                })->orWhereNotNull('staff_id');
            })
            ->where(function ($q) {
                $q->where('status', 'active')
                  ->orWhere('status', '1')
                  ->orWhereNull('status');
            })
            ->get();

        if ($staffMembers->isEmpty()) {
            $staffMembers = User::where('salon_id', $salon->id)->take(5)->get();
        }

        if ($staffMembers->isEmpty()) {
            return ['error' => 'No active staff available in this salon.'];
        }

        // Analyze staff load for target date
        $staffScores = [];

        foreach ($staffMembers as $staff) {
            $existingBookingsCount = Booking::where('salon_id', $salon->id)
                ->where('staff_id', $staff->id)
                ->whereDate('start_time', $targetDate)
                ->where('status', '!=', 'cancelled')
                ->count();

            // Check if customer had previous 5-star or repeated bookings with this staff
            $pastCustomerVisits = 0;
            if ($customerId) {
                $pastCustomerVisits = Booking::where('salon_id', $salon->id)
                    ->where('customer_id', $customerId)
                    ->where('staff_id', $staff->id)
                    ->count();
            }

            // AI Match Score Formula
            $loadPenalty = $existingBookingsCount * 15;
            $affinityBonus = $pastCustomerVisits * 25;
            $matchScore = max(10, min(100, 80 - $loadPenalty + $affinityBonus));

            $staffScores[] = [
                'staff_id' => $staff->id,
                'staff_name' => $staff->name,
                'current_bookings_count' => $existingBookingsCount,
                'past_customer_affinity' => $pastCustomerVisits > 0,
                'ai_match_score' => $matchScore,
                'suggested_time_slots' => $this->generateAvailableSlotsForStaff($salon, $staff, $targetDate, $durationMinutes),
            ];
        }

        // Sort staff by highest AI match score
        usort($staffScores, fn($a, $b) => $b['ai_match_score'] <=> $a['ai_match_score']);

        return [
            'service_name' => $service->name,
            'target_date' => $targetDate->format('Y-m-d'),
            'recommended_staff' => $staffScores[0]['staff_name'] ?? 'Best Available Staff',
            'top_recommendation' => $staffScores[0] ?? null,
            'all_staff_options' => $staffScores,
        ];
    }

    /**
     * Autonomous 48-Hour Slow Slot Filler (from Architecture Plan Section 3.1.1):
     * Identifies empty chair blocks in the next 48 hours and generates targeted WhatsApp flash invites.
     */
    public function detect48HourSlowSlots(Salon $salon): array
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        $dayAfter = Carbon::today()->addDays(2);

        $daysToCheck = [$tomorrow, $dayAfter];
        $slowSlots = [];

        $activeStaff = User::where('salon_id', $salon->id)
            ->where(function ($q) {
                $q->whereHas('roles', fn($r) => $r->whereIn('name', ['employee', 'staff', 'stylist', 'barber']))
                  ->orWhereNotNull('staff_id');
            })
            ->where(fn($q) => $q->where('status', 'active')->orWhere('status', '1')->orWhereNull('status'))
            ->get();

        if ($activeStaff->isEmpty()) {
            $activeStaff = User::where('salon_id', $salon->id)->take(3)->get();
        }

        foreach ($daysToCheck as $date) {
            foreach ($activeStaff as $staff) {
                $slots = $this->generateAvailableSlotsForStaff($salon, $staff, $date, 30);
                if (!empty($slots)) {
                    $slowSlots[] = [
                        'date' => $date->format('M d, Y'),
                        'day' => $date->format('l'),
                        'staff_name' => $staff->name,
                        'staff_id' => $staff->id,
                        'available_slots' => array_slice($slots, 0, 3),
                    ];
                }
            }
        }

        // Query real database clients who haven't visited in 25+ days
        $cutoffDate = Carbon::now()->subDays(25);
        $targetedClients = \App\Models\Customer::where('salon_id', $salon->id)
            ->where(function ($q) use ($cutoffDate) {
                $q->where('last_visit_at', '<=', $cutoffDate)
                  ->orWhereNull('last_visit_at');
            })
            ->take(8)
            ->get(['id', 'name', 'phone', 'customer_id', 'last_visit_at']);

        $slotCount = count($slowSlots);
        $clientCount = $targetedClients->count();

        if (empty($slowSlots)) {
            return [
                'status' => 'success',
                'message' => "48-Hour Slow Slot Filler: No open chair blocks detected in the next 48 hours. Capacity is currently fully utilized across all active staff for {$salon->name}.",
                'slow_slots_count' => 0,
                'slow_slots' => [],
                'targeted_clients_count' => $clientCount,
                'campaign_preview' => null,
                'discount_code' => null,
            ];
        }

        $sampleSlot = $slowSlots[0];
        $sampleTime = !empty($sampleSlot['available_slots']) ? $sampleSlot['available_slots'][0] : '11:30 AM';
        $sampleStaff = $sampleSlot['staff_name'] ?? 'our top stylist';
        $dateLabel = ($sampleSlot['date'] === Carbon::tomorrow()->format('M d, Y')) ? 'tomorrow' : "on {$sampleSlot['date']}";

        $campaignMessage = "Exclusive opening {$dateLabel} at {$sampleTime} with {$sampleStaff} at {$salon->name}! Reply '1' to book with a 15% VIP discount.";

        return [
            'status' => 'success',
            'message' => "48-Hour Slow Slot Filler: Identified {$slotCount} open chair blocks in the next 48 hours. Prepared targeted WhatsApp flash offers for {$clientCount} clients of {$salon->name}.",
            'slow_slots_count' => $slotCount,
            'slow_slots' => array_slice($slowSlots, 0, 6),
            'targeted_clients_count' => $clientCount,
            'campaign_preview' => $campaignMessage,
            'discount_code' => 'AI48FLASH15',
        ];
    }

    /**
     * Generate available slot times for staff on date.
     */
    private function generateAvailableSlotsForStaff(Salon $salon, User $staff, Carbon $date, int $durationMinutes): array
    {
        $slots = [];
        $startHour = 9;  // 9:00 AM
        $endHour = 18;  // 6:00 PM

        $bookedSlots = Booking::where('salon_id', $salon->id)
            ->where('staff_id', $staff->id)
            ->whereDate('start_time', $date)
            ->where('status', '!=', 'cancelled')
            ->get();

        for ($h = $startHour; $h < $endHour; $h++) {
            $slotStart = (clone $date)->setTime($h, 0, 0);
            $slotEnd = (clone $slotStart)->addMinutes($durationMinutes);

            // Check collision with existing bookings
            $isOverlap = false;
            foreach ($bookedSlots as $b) {
                $bStart = Carbon::parse($b->start_time);
                $bEnd = Carbon::parse($b->end_time);

                if ($slotStart < $bEnd && $slotEnd > $bStart) {
                    $isOverlap = true;
                    break;
                }
            }

            if (!$isOverlap) {
                $slots[] = $slotStart->format('g:i A');
            }
        }

        return array_slice($slots, 0, 4); // Top 4 open slots
    }
}
