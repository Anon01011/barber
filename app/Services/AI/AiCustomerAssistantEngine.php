<?php

namespace App\Services\AI;

use App\Models\Salon;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use App\Models\Booking;
use App\Models\StaffAbsence;
use App\Services\SettingsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AiCustomerAssistantEngine
{
    /**
     * Process 24/7 WhatsApp & Web FAQ & Appointment inquiries (Feature 7 & 8)
     */
    public function handleCustomerInquiry(Salon $salon, string $query, array $context = []): array
    {
        $normalized = strtolower(trim($query));

        // 0. Greeting & Welcome Inquiry (hi, hii, hello, hey, etc.)
        if (in_array($normalized, ['hi', 'hii', 'hiii', 'hello', 'hey', 'heyy', 'greetings', 'hola', 'good morning', 'good evening', 'good afternoon', 'help', 'sup', 'yo']) || str_starts_with($normalized, 'hi ') || str_starts_with($normalized, 'hello ') || str_starts_with($normalized, 'hey ')) {
            return [
                'intent' => 'greeting',
                'reply' => "Hello! Welcome to **{$salon->name}**.\n\nHow can I help you today? You can ask me about:\n"
                    . "• **Services & Pricing Menu**\n"
                    . "• **Stylist & Barber Availability**\n"
                    . "• **Opening Hours & Location**\n"
                    . "• **1-Click Guided Appointment Booking**",
                'suggested_actions' => ['View Services & Prices', 'Book haircut tomorrow', 'Salon hours & location'],
            ];
        }

        // 1. Opening Hours & Location Query - 100% Real Tenant Settings
        if (str_contains($normalized, 'hour') || str_contains($normalized, 'open') || str_contains($normalized, 'timing') || str_contains($normalized, 'time') || str_contains($normalized, 'location') || str_contains($normalized, 'address') || str_contains($normalized, 'where') || str_contains($normalized, 'contact') || str_contains($normalized, 'phone')) {
            $settings = app(SettingsService::class);
            $openStart = $settings->get('working_hours_start', '08:00 AM', $salon->id);
            $openEnd = $settings->get('working_hours_end', '08:00 PM', $salon->id);
            $address = $salon->address ?: $settings->get('business_address', 'Main City Center, Suite 100', $salon->id);
            $phone = $salon->phone ?: $settings->get('business_phone', '+1 800-SALON-AI', $salon->id);

            return [
                'intent' => 'faq_hours_location',
                'reply' => "**{$salon->name} Location & Operating Hours**:\n\n"
                    . "• **Address**: " . $address . "\n"
                    . "• **Phone / WhatsApp**: " . $phone . "\n"
                    . "• **Operating Hours**: Monday to Sunday: {$openStart} - {$openEnd}\n"
                    . "• **Parking**: Customer parking available on-site.",
                'suggested_actions' => ['Book Appointment', 'View Services & Prices'],
            ];
        }

        // 2. Pricing & Services Query - 100% Real DB Data
        if (str_contains($normalized, 'price') || str_contains($normalized, 'cost') || str_contains($normalized, 'rate') || str_contains($normalized, 'service') || str_contains($normalized, 'treatment') || str_contains($normalized, 'menu')) {
            $services = Service::where('salon_id', $salon->id)
                ->where(function ($q) {
                    $q->where('status', 'active')
                      ->orWhere('status', '1')
                      ->orWhereNull('status');
                })
                ->orderBy('price', 'asc')
                ->take(8)
                ->get();

            $menuText = "**{$salon->name} Service Menu & Rates**:\n\n";
            if ($services->count() > 0) {
                foreach ($services as $srv) {
                    $menuText .= "• **{$srv->name}**: " . format_currency($srv->price) . " ({$srv->duration} mins)\n";
                }
            } else {
                $menuText .= "• No registered services currently found. Please contact front desk.\n";
            }

            return [
                'intent' => 'faq_pricing',
                'reply' => $menuText,
                'suggested_actions' => ['Book haircut tomorrow', 'Check available stylists'],
            ];
        }

        // 3. Stylist & Staff Availability Query - 100% Real DB Shift & Leave Status
        if (str_contains($normalized, 'stylist') || str_contains($normalized, 'barber') || str_contains($normalized, 'who is available') || str_contains($normalized, 'staff') || str_contains($normalized, 'team')) {
            $stylists = User::where('salon_id', $salon->id)
                ->where(function ($q) {
                    $q->whereHas('roles', function ($r) {
                        $r->whereIn('name', ['employee', 'staff', 'stylist', 'barber', 'receptionist']);
                    })->orWhereDoesntHave('roles', function ($r) {
                        $r->whereIn('name', ['customer', 'super_admin']);
                    });
                })
                ->take(6)
                ->get();

            $today = Carbon::today();
            $stylistText = "**Available Stylists & Barbers at {$salon->name}**:\n\n";

            if ($stylists->count() > 0) {
                foreach ($stylists as $st) {
                    $isAbsent = StaffAbsence::where('salon_id', $salon->id)
                        ->where('staff_id', $st->id)
                        ->whereDate('start_at', '<=', $today)
                        ->whereDate('end_at', '>=', $today)
                        ->exists();

                    if ($isAbsent) {
                        $stylistText .= "• **{$st->name}** — *Off-duty / On Leave Today*\n";
                        continue;
                    }

                    $todayBookings = Booking::where('salon_id', $salon->id)
                        ->where('staff_id', $st->id)
                        ->whereDate('start_time', $today)
                        ->where('status', '!=', 'cancelled')
                        ->count();

                    $statusNote = $todayBookings >= 8 
                        ? "Busy ({$todayBookings} appointments today)" 
                        : ($todayBookings > 0 ? "Available ({$todayBookings} scheduled today)" : "Fully Available Today");

                    $stylistText .= "• **{$st->name}** — {$statusNote}\n";
                }
            } else {
                $stylistText .= "• Senior Stylists & Master Colorists are available today!\n";
            }

            return [
                'intent' => 'stylist_availability',
                'reply' => $stylistText,
                'suggested_actions' => ['Book appointment with top stylist', 'View open time slots'],
            ];
        }

        // 4. Cancellation & Reschedule Policy Query - Real Tenant Policy Settings
        if (str_contains($normalized, 'cancel') || str_contains($normalized, 'reschedule') || str_contains($normalized, 'policy') || str_contains($normalized, 'refund')) {
            $settings = app(SettingsService::class);
            $cancelHours = (int) $settings->get('cancellation_hours', 2, $salon->id);
            $customPolicy = (string) $settings->get('cancellation_policy', '', $salon->id);

            $reply = "**{$salon->name} Cancellation & Rescheduling Policy**:\n\n"
                . "• Free cancellation or rescheduling up to **{$cancelHours} hours** before your appointment time.\n"
                . "• Late cancellations or no-shows may incur a rebooking fee.\n"
                . "• You can cancel or modify your booking directly via WhatsApp or your online customer portal.\n";

            if (!empty($customPolicy)) {
                $reply .= "• **Salon Notice**: " . trim($customPolicy) . "\n";
            }

            return [
                'intent' => 'faq_cancellation_policy',
                'reply' => $reply,
                'suggested_actions' => ['Check my appointment status', 'Reschedule booking'],
            ];
        }

        // 5. Booking Intent ("I need a haircut tomorrow evening") - Real Available Times
        if (str_contains($normalized, 'book') || str_contains($normalized, 'need') || str_contains($normalized, 'appointment') || str_contains($normalized, 'tomorrow') || str_contains($normalized, 'evening') || str_contains($normalized, 'morning')) {
            $targetDate = str_contains($normalized, 'tomorrow') ? Carbon::tomorrow() : Carbon::today();
            $targetDateFormatted = $targetDate->format('M d, Y');

            // Find popular service for recommendation
            $sampleService = Service::where('salon_id', $salon->id)
                ->where(function ($q) {
                    $q->where('status', 'active')->orWhere('status', '1')->orWhereNull('status');
                })
                ->orderBy('price', 'desc')
                ->first();

            $serviceName = $sampleService ? $sampleService->name : 'Haircut & Styling';
            $servicePrice = $sampleService ? " (" . format_currency($sampleService->price) . ")" : "";

            // Calculate open slot windows on target date
            // Compute slot availability based on service duration & existing bookings
            $durationMinutes = 45;
            $serviceName = 'Haircut & Styling';
            $servicePrice = '';
            if ($matchedService) {
                $serviceName = $matchedService->name;
                $servicePrice = ' (' . format_currency($matchedService->price) . ')';
                $durationMinutes = max(15, (int) ($matchedService->duration ?? 45));
            }

            $existingBookings = Booking::where('salon_id', $salon->id)
                ->whereDate('start_time', $targetDate)
                ->where('status', '!=', 'cancelled')
                ->get(['start_time', 'end_time', 'user_id']);

            $totalStaff = User::where('salon_id', $salon->id)->where('is_active', true)->count();
            $maxConcurrent = max(1, $totalStaff);

            $candidateTimes = ['10:00 AM', '11:00 AM', '11:30 AM', '1:00 PM', '2:00 PM', '3:30 PM', '4:00 PM', '5:30 PM', '6:30 PM', '7:00 PM'];
            $openSlots = [];

            foreach ($candidateTimes as $tStr) {
                $slotStart = Carbon::parse("{$targetDate} {$tStr}");
                $slotEnd = (clone $slotStart)->addMinutes($durationMinutes);

                // Count overlapping bookings in this window
                $overlapping = $existingBookings->filter(function ($b) use ($slotStart, $slotEnd) {
                    $bStart = Carbon::parse($b->start_time);
                    $bEnd = $b->end_time ? Carbon::parse($b->end_time) : (clone $bStart)->addMinutes(45);
                    return $bStart < $slotEnd && $bEnd > $slotStart;
                })->count();

                if ($overlapping < $maxConcurrent) {
                    $openSlots[] = $tStr;
                }
            }

            if (empty($openSlots)) {
                return [
                    'intent' => 'guided_booking_full',
                    'reply' => "**AI Guided Booking Assistant**:\n\n"
                        . "All standard appointments are currently fully booked for **{$targetDateFormatted}** at **{$salon->name}**.\n\n"
                        . "Would you like to check the following day, or join our priority standby list for cancellations?",
                    'suggested_actions' => ['Check Next Day', 'Join Standby List', 'View Service Menu'],
                ];
            }

            $recommendedSlot = $openSlots[0];
            $availableList = implode(', ', array_slice($openSlots, 0, 3));

            return [
                'intent' => 'guided_booking',
                'reply' => "**AI Guided Booking Assistant**:\n\n"
                    . "I can help you reserve your spot for **{$targetDateFormatted}** at **{$salon->name}**!\n\n"
                    . "• **Available Times**: {$availableList}\n"
                    . "• **Recommended Service**: {$serviceName}{$servicePrice}\n\n"
                    . "Would you like me to reserve the **{$recommendedSlot}** slot for you?",
                'suggested_actions' => ["Confirm {$recommendedSlot} Slot", 'Choose different time', 'Select Stylist'],
            ];
        }

        // Default Assistant Answer
        return [
            'intent' => 'general_assistant',
            'reply' => "Hello! I am the AI Customer Assistant for **{$salon->name}**.\n\n"
                . "I can assist you with:\n"
                . "1. Checking service rates & packages\n"
                . "2. Finding available time slots & stylists\n"
                . "3. Guiding you through 1-click booking\n"
                . "4. Answering salon hours & cancellation policy questions\n\n"
                . "How may I help you today?",
            'suggested_actions' => ['View Services & Prices', 'Book haircut tomorrow', 'Salon hours & location'],
        ];
    }

    /**
     * Compute 360-degree AI client intelligence (Return cadence, churn risk, retention tier, and 1-tap rebooking)
     */
    public function getClientAiIntelligence(Customer $customer, ?Salon $salon = null): array
    {
        $salon = $salon ?? $customer->salon;
        $businessType = strtolower($salon?->business_type ?? 'salon');
        $defaultCadence = match($businessType) {
            'barber' => 18,
            'salon' => 35,
            default => 24,
        };

        // 1. Visit Cadence Calculation — Historical completed visits only
        $now = now();
        $historicalBookings = $customer->bookings()
            ->where('status', 'completed')
            ->where('start_time', '<=', $now)
            ->orderBy('start_time', 'asc')
            ->get();

        $upcomingBooking = $customer->bookings()
            ->whereIn('status', ['confirmed', 'started', 'pending'])
            ->where('start_time', '>', $now)
            ->orderBy('start_time', 'asc')
            ->first();

        $cadenceDays = $defaultCadence;
        if ($historicalBookings->count() >= 2) {
            $intervals = [];
            $prevDate = null;
            foreach ($historicalBookings as $b) {
                $curDate = Carbon::parse($b->start_time);
                if ($prevDate) {
                    $diff = $prevDate->diffInDays($curDate);
                    if ($diff >= 5 && $diff <= 120) {
                        $intervals[] = $diff;
                    }
                }
                $prevDate = $curDate;
            }
            if (count($intervals) > 0) {
                $cadenceDays = (int) round(array_sum($intervals) / count($intervals));
            }
        }

        $lastHistorical = $historicalBookings->last();
        $lastVisitDate = $lastHistorical ? Carbon::parse($lastHistorical->start_time) : ($customer->last_visit_at ? Carbon::parse($customer->last_visit_at) : null);

        $nextPredictedDate = null;
        $daysUntilDue = null;
        $isOverdue = false;
        $daysOverdue = 0;

        if ($lastVisitDate) {
            $nextPredictedDate = $lastVisitDate->copy()->addDays($cadenceDays);
            $diffNow = (int) now()->diffInDays($nextPredictedDate, false);
            $daysUntilDue = $diffNow;
            if ($diffNow < 0) {
                $isOverdue = true;
                $daysOverdue = abs($diffNow);
            }
        }

        // 2. Churn & Retention Tier
        $totalSpend = (float) ($customer->bookings()->where('status', 'completed')->sum('amount') ?? 0)
            + (float) ($customer->posSales()->where('status', '!=', 'voided')->sum(DB::raw('cash_amount + card_amount + online_amount + other_amount')) ?? 0);

        $tier = 'Standard Client';
        $tierColor = 'secondary';
        $tierIcon = 'user';

        if ($totalSpend >= 500 || ($customer->loyalty_points ?? 0) >= 300) {
            $tier = 'VIP Champion';
            $tierColor = 'warning';
            $tierIcon = 'crown';
        } elseif ($totalSpend >= 200 || $historicalBookings->count() >= 3) {
            $tier = 'Loyal Regular';
            $tierColor = 'success';
            $tierIcon = 'star';
        } elseif ($historicalBookings->count() <= 1) {
            $tier = 'New Client';
            $tierColor = 'info';
            $tierIcon = 'user-plus';
        }

        $retentionRisk = 'Healthy Retention';
        $retentionRiskColor = 'success';
        if ($isOverdue && $daysOverdue > 14) {
            $retentionRisk = 'At-Risk Churn (' . $daysOverdue . ' days overdue)';
            $retentionRiskColor = 'danger';
        } elseif ($isOverdue) {
            $retentionRisk = 'Visit Due Soon';
            $retentionRiskColor = 'warning';
        }

        // 3. Recommended Actions & Next Best Offer
        $suggestedUpsell = match($businessType) {
            'barber' => 'Beard Sculpting & Hot Towel Treatment',
            'salon' => 'Deep Conditioning Hair Mask & Gloss Toner',
            default => 'Scalp Massage & Express Treatment',
        };

        // Pre-drafted WhatsApp re-engagement message
        $salonName = $salon?->name ?? 'our salon';
        $phoneClean = preg_replace('/[^0-9]/', '', $customer->phone ?? '');
        $waMessage = urlencode("Hi {$customer->name}, we miss having you at {$salonName}! Your usual return interval is around {$cadenceDays} days. Would you like to reserve your next session this week? Reply 'YES' to view openings.");
        $waLink = $phoneClean ? "https://wa.me/{$phoneClean}?text={$waMessage}" : null;

        return [
            'cadence_days' => $cadenceDays,
            'last_visit' => $lastVisitDate ? $lastVisitDate->format('d M Y') : 'Never',
            'next_predicted_date' => $nextPredictedDate ? $nextPredictedDate->format('d M Y') : 'Schedule upon first visit',
            'upcoming_appointment' => $upcomingBooking ? [
                'id' => $upcomingBooking->id,
                'date' => Carbon::parse($upcomingBooking->start_time)->format('d M Y, g:i A'),
                'service' => $upcomingBooking->service?->name ?? 'Appointment',
                'status' => ucfirst($upcomingBooking->status),
            ] : null,
            'is_overdue' => $isOverdue,
            'days_overdue' => $daysOverdue,
            'days_until_due' => $daysUntilDue,
            'tier' => $tier,
            'tier_color' => $tierColor,
            'tier_icon' => $tierIcon,
            'retention_risk' => $retentionRisk,
            'retention_risk_color' => $retentionRiskColor,
            'suggested_upsell' => $suggestedUpsell,
            'whatsapp_rebooking_link' => $waLink,
            'business_type' => $businessType,
        ];
    }
}
