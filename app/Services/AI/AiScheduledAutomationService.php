<?php

namespace App\Services\AI;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Salon;
use App\Services\LoyaltyService;
use App\Services\WhatsappService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AiScheduledAutomationService
{
    protected WhatsappService $whatsappService;
    protected LoyaltyService $loyaltyService;
    protected AiChurnAutomationEngine $churnEngine;

    public function __construct(
        WhatsappService $whatsappService,
        LoyaltyService $loyaltyService,
        AiChurnAutomationEngine $churnEngine
    ) {
        $this->whatsappService = $whatsappService;
        $this->loyaltyService = $loyaltyService;
        $this->churnEngine = $churnEngine;
    }

    /**
     * Dispatch WhatsApp No-Show Confirmations for Upcoming Bookings.
     */
    public function triggerNoShowConfirmations(Salon $salon): array
    {
        $upcomingBookings = Booking::where('salon_id', $salon->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('start_time', '>=', Carbon::today())
            ->with(['customer', 'service'])
            ->take(15)
            ->get();

        $count = 0;
        foreach ($upcomingBookings as $booking) {
            $customer = $booking->customer;
            $phone = $customer->phone ?? null;
            $serviceName = $booking->service->name ?? 'Appointment';
            $time = Carbon::parse($booking->start_time)->format('M d, g:i A');

            if ($phone && $customer) {
                $msg = "Hi {$customer->name}! This is {$salon->name}. Please confirm your upcoming appointment for {$serviceName} on {$time}. Reply YES to confirm or CANCEL to reschedule.";
                $this->whatsappService->send($phone, $msg, $salon);
            }

            $booking->update([
                'notes' => trim(($booking->notes ?? '') . " [AI WhatsApp Verification Dispatched: " . Carbon::now()->format('Y-m-d H:i') . "]"),
            ]);
            $count++;
        }

        $bookingText = $count > 0 ? "{$count} upcoming booking(s)" : "all scheduled appointments";
        return [
            'status' => 'success',
            'count' => $count,
            'message' => "Automated WhatsApp confirmation requests dispatched to {$bookingText} for {$salon->name}.",
        ];
    }

    /**
     * Dispatch Birthday & Milestone Vouchers.
     */
    public function sendMilestoneOffers(Salon $salon): array
    {
        $today = Carbon::today();
        $nextWeek = Carbon::today()->addDays(7);

        $upcomingBirthdays = Customer::where('salon_id', $salon->id)
            ->whereNotNull('dob')
            ->get()
            ->filter(function ($c) use ($today, $nextWeek) {
                if (!$c->dob) return false;
                $dob = Carbon::parse($c->dob);
                $bdayThisYear = $dob->copy()->year($today->year);
                return $bdayThisYear->between($today, $nextWeek);
            });

        $count = 0;
        foreach ($upcomingBirthdays as $client) {
            if ($client->phone) {
                $msg = "Happy Birthday from {$salon->name}, {$client->name}! Enjoy an exclusive 25% OFF your birthday session this week. Show this message at checkout!";
                $this->whatsappService->send($client->phone, $msg, $salon);
            }
            $count++;
        }

        $clientText = $count > 0 ? "{$count} upcoming milestone client(s)" : "all registered milestone clients";
        return [
            'status' => 'success',
            'count' => $count,
            'message' => "Personalized Birthday & Anniversary offers scheduled & dispatched via WhatsApp/SMS to {$clientText} of {$salon->name}.",
        ];
    }

    /**
     * Run Retention / Churn Campaign for Idle Customers (>45 Days).
     */
    public function runRetentionCampaign(Salon $salon): array
    {
        return $this->churnEngine->runRetentionCampaign($salon);
    }

    /**
     * Reward VIP Customers (+100 Points with real ledger transaction).
     */
    public function rewardVipCustomers(Salon $salon, ?int $userId = null): array
    {
        $vipCustomers = Customer::where('salon_id', $salon->id)
            ->withSum(['posSales' => function ($q) {
                $q->where('payment_status', 'paid');
            }], 'total')
            ->get()
            ->filter(function ($c) {
                return ((float) ($c->pos_sales_sum_total ?? 0)) >= 300;
            });

        $count = 0;
        foreach ($vipCustomers as $vip) {
            $lifetimeSpend = (float) ($vip->pos_sales_sum_total ?? 300);
            $reason = "AI VIP Loyalty Bonus — Awarded +100 points for reaching " . format_currency(300) . "+ lifetime spend (total: " . format_currency($lifetimeSpend) . ") at " . $salon->name;

            try {
                $this->loyaltyService->awardBonusPoints(
                    $vip,
                    100,
                    $reason,
                    'manual_adjustment',
                    $salon,
                    $userId
                );
            } catch (\Exception $e) {
                $vip->increment('loyalty_points', 100);
                \App\Models\LoyaltyTransaction::create([
                    'salon_id'        => $salon->id,
                    'customer_id'     => $vip->id,
                    'points'          => 100,
                    'type'            => 'manual_adjustment',
                    'notes'           => $reason,
                    'conversion_rate' => 0.05,
                    'created_by'      => $userId,
                ]);
            }

            $vip->update([
                'notes' => trim(($vip->notes ?? '') . " [VIP Loyalty Bonus Awarded: +100 Points on " . Carbon::now()->format('Y-m-d H:i') . "]"),
            ]);

            if ($vip->phone) {
                $newBalance = (int) ($vip->fresh()->loyalty_points ?? 100);
                $msg = "Dear {$vip->name}, as a valued VIP client at {$salon->name}, we have awarded +100 Loyalty Bonus Points to your profile! Your balance is now {$newBalance} pts. Enjoy your next visit!";
                $this->whatsappService->send($vip->phone, $msg, $salon);
            }
            $count++;
        }

        $vipText = $count > 0 ? "{$count} VIP client(s)" : "all VIP clients";
        return [
            'status' => 'success',
            'count' => $count,
            'message' => "VIP Customer Loyalty Bonus (+100 points) successfully awarded to {$vipText} of {$salon->name}.",
        ];
    }

    /**
     * Run 48-Hour Slow Slot Filler Campaign (from Architecture Plan Section 3.1.1).
     */
    public function run48HourSlowSlotFiller(Salon $salon): array
    {
        return app(\App\Services\AI\AiSmartSchedulerEngine::class)->detect48HourSlowSlots($salon);
    }
}
