<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\SaasPayment;
use App\Services\PaymentGateway\StripeService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $stripeService;

    public function __construct(StripeService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

    /**
     * Create payment intent for subscription
     */
    public function createPaymentIntent(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($request->plan_id);
        $salon = auth()->user()->salon;

        try {
            $currency = system_currency();
            $paymentIntent = $this->stripeService->createPaymentIntent(
                $plan->price,
                $currency,
                [
                    'salon_id' => (string) $salon->id,
                    'plan_id' => (string) $plan->id,
                ]
            );

            // Persist pending payment intent record so webhooks can reconcile even if browser disconnects
            SaasPayment::firstOrCreate(
                ['transaction_id' => $paymentIntent['id']],
                [
                    'salon_id' => $salon->id,
                    'subscription_id' => $salon->subscription?->id,
                    'amount' => $plan->price,
                    'currency' => strtoupper($currency),
                    'payment_method' => 'stripe',
                    'status' => 'pending',
                    'metadata' => [
                        'salon_id' => $salon->id,
                        'plan_id' => $plan->id,
                    ],
                ]
            );

            return response()->json([
                'clientSecret' => $paymentIntent['client_secret'],
                'paymentIntentId' => $paymentIntent['id'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to create payment intent: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Confirm payment and create subscription
     */
    public function confirmPayment(Request $request)
    {
        $request->validate([
            'payment_intent_id' => 'required|string|max:255',
            'plan_id' => 'required|exists:plans,id',
        ]);

        $salon = auth()->user()->salon;
        if (!$salon) {
            return response()->json(['success' => false, 'message' => 'No salon associated with account.'], 403);
        }

        $plan = Plan::findOrFail($request->plan_id);

        try {
            // Confirm payment with Stripe
            $payment = $this->stripeService->confirmPayment($request->payment_intent_id);

            if (($payment['status'] ?? null) !== 'succeeded') {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment failed or incomplete. Please try again.',
                ], 400);
            }

            // Verify PaymentIntent belongs to this salon & requested plan and covers plan price
            $intentMeta = $payment['metadata'] ?? [];
            $intentSalonId = (int) ($intentMeta['salon_id'] ?? 0);
            $intentPlanId = (int) ($intentMeta['plan_id'] ?? 0);
            $amountReceived = (float) ($payment['amount_received'] ?? 0);

            if ($intentSalonId !== (int) $salon->id || $intentPlanId !== (int) $plan->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment verification mismatch for this salon or plan.',
                ], 403);
            }

            if (($amountReceived + 0.01) < (float) $plan->price) {
                return response()->json([
                    'success' => false,
                    'message' => 'Received payment amount does not match the selected plan price.',
                ], 422);
            }

            $subscription = \DB::transaction(function () use ($request, $salon, $plan, $amountReceived, $payment) {
                $existing = SaasPayment::where('transaction_id', $request->payment_intent_id)
                    ->lockForUpdate()
                    ->first();

                if ($existing && $existing->status === 'completed') {
                    return 'REPLAY';
                }

                // Create or upgrade subscription
                $currentSubscription = $salon->subscription;

                if ($currentSubscription) {
                    $sub = $currentSubscription->upgradeTo($plan);
                } else {
                    $sub = \App\Models\Subscription::create([
                        'salon_id' => $salon->id,
                        'plan_id' => $plan->id,
                        'starts_at' => now(),
                        'ends_at' => now()->addDays((int) $plan->duration_in_days),
                        'status' => 'active',
                    ]);
                }

                // Sync permissions for the new plan
                \App\Services\SalonRoleSeederService::seedDefaultRoles($salon->id, $plan);

                // Update salon status and current subscription ID
                $salon->update([
                    'subscription_status' => 'active',
                    'is_active' => true,
                    'subscription_id' => $sub->id
                ]);

                // Update existing pending payment or create completed payment record
                SaasPayment::updateOrCreate(
                    ['transaction_id' => $request->payment_intent_id],
                    [
                        'salon_id' => $salon->id,
                        'subscription_id' => $sub->id,
                        'amount' => $amountReceived > 0 ? $amountReceived : $plan->price,
                        'currency' => strtoupper($payment['currency'] ?? system_currency()),
                        'payment_method' => 'stripe',
                        'status' => 'completed',
                        'paid_at' => now(),
                        'metadata' => [
                            'salon_id' => $salon->id,
                            'plan_id' => $plan->id,
                        ],
                    ]
                );

                return $sub;
            });

            if ($subscription === 'REPLAY') {
                return response()->json([
                    'success' => false,
                    'message' => 'This payment transaction has already been processed.',
                ], 409);
            }

            \App\Http\Controllers\SuperAdmin\DashboardController::clearCache();

            return response()->json([
                'success' => true,
                'message' => 'Payment successful! Your subscription has been activated.',
                'subscription' => $subscription,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Payment confirmation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get payment history
     */
    public function history()
    {
        $salon = auth()->user()->salon;
        $payments = SaasPayment::where('salon_id', $salon->id)
            ->with('subscription.plan')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('saas.payments.history', compact('payments'));
    }

    /**
     * Show payment details
     */
    public function show($id)
    {
        $salon = auth()->user()->salon;
        $payment = SaasPayment::where('salon_id', $salon->id)
            ->with('subscription.plan')
            ->findOrFail($id);

        return view('saas.payments.show', compact('payment'));
    }
}
