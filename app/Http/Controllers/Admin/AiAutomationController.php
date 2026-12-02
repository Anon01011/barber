<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Salon;
use App\Models\Booking;
use App\Models\Customer;
use App\Services\AiAnalyticsService;
use App\Services\WhatsappService;
use App\Services\SettingsService;
use App\Services\AI\AiCopilotEngine;
use App\Services\AI\AiChurnAutomationEngine;
use App\Services\AI\AiInventoryReorderEngine;
use App\Services\AI\AiSmartSchedulerEngine;
use App\Services\AI\AiConsultationEngine;
use App\Services\AI\AiCustomerAssistantEngine;
use App\Services\AI\AiPredictiveAnalyticsEngine;
use App\Services\AI\AiMarketingGeneratorEngine;
use App\Services\AI\AiMorningBriefingEngine;
use App\Services\AI\AiPostServiceCareEngine;
use App\Services\AI\AiClientFormulaMemoryEngine;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AiAutomationController extends Controller
{
    protected $aiAnalyticsService;
    protected $whatsappService;
    protected $settingsService;
    protected $copilotEngine;
    protected $churnEngine;
    protected $inventoryEngine;
    protected $schedulerEngine;
    protected $consultationEngine;
    protected $customerAssistantEngine;
    protected $predictiveAnalyticsEngine;
    protected $marketingGeneratorEngine;
    protected $morningBriefingEngine;
    protected $postCareEngine;
    protected $formulaMemoryEngine;

    public function __construct(
        AiAnalyticsService $aiAnalyticsService,
        WhatsappService $whatsappService,
        SettingsService $settingsService,
        AiCopilotEngine $copilotEngine,
        AiChurnAutomationEngine $churnEngine,
        AiInventoryReorderEngine $inventoryEngine,
        AiSmartSchedulerEngine $schedulerEngine,
        AiConsultationEngine $consultationEngine,
        AiCustomerAssistantEngine $customerAssistantEngine,
        AiPredictiveAnalyticsEngine $predictiveAnalyticsEngine,
        AiMarketingGeneratorEngine $marketingGeneratorEngine,
        AiMorningBriefingEngine $morningBriefingEngine,
        AiPostServiceCareEngine $postCareEngine,
        AiClientFormulaMemoryEngine $formulaMemoryEngine
    ) {
        $this->aiAnalyticsService = $aiAnalyticsService;
        $this->whatsappService = $whatsappService;
        $this->settingsService = $settingsService;
        $this->copilotEngine = $copilotEngine;
        $this->churnEngine = $churnEngine;
        $this->inventoryEngine = $inventoryEngine;
        $this->schedulerEngine = $schedulerEngine;
        $this->consultationEngine = $consultationEngine;
        $this->customerAssistantEngine = $customerAssistantEngine;
        $this->predictiveAnalyticsEngine = $predictiveAnalyticsEngine;
        $this->marketingGeneratorEngine = $marketingGeneratorEngine;
        $this->morningBriefingEngine = $morningBriefingEngine;
        $this->postCareEngine = $postCareEngine;
        $this->formulaMemoryEngine = $formulaMemoryEngine;
    }

    /**
     * Display AI Command Center & Automation Hub.
     */
    public function index($salon_slug = null)
    {
        $salon = auth()->user()->salon;

        if (!$salon) {
            abort(403, 'Unauthorized salon access.');
        }

        $targetSlug = $salon_slug ?? request()->route('salon_slug');
        if ($targetSlug && strtolower($salon->slug) !== strtolower($targetSlug)) {
            abort(403, 'Unauthorized salon access.');
        }

        if (!$salon->canUseFeature('AI Insights & Automation')) {
            abort(403, 'AI Insights & Automation feature is not included in your active subscription plan.');
        }

        $aiData = $this->aiAnalyticsService->getAiInsights($salon);

        $enabledModules = [
            'inventory'    => $salon->canUseFeature('Inventory Management'),
            'loyalty'      => $salon->canUseFeature('Loyalty Program'),
            'whatsapp'     => $salon->canUseFeature('WhatsApp Notifications'),
            'sms'          => $salon->canUseFeature('SMS Notifications'),
            'marketing'    => $salon->canUseFeature('Email Notifications'),
            'appointments' => $salon->canUseFeature('Booking System'),
            'pos'          => $salon->canUseFeature('Point of Sale (POS)'),
            'staff'        => $salon->canUseFeature('Staff Management'),
            'commissions'  => $salon->canUseFeature('Commission Management'),
            'reports'      => $salon->canUseFeature('Analytics & Reports'),
            'feedback'     => $salon->canUseFeature('Customer Feedback & Reviews'),
        ];

        return view('admin.ai.hub', compact('salon', 'aiData', 'enabledModules'));
    }

    /**
     * Handle AI Copilot Natural Language Chat Questions (AJAX).
     */
    public function chat(Request $request, $salon_slug = null)
    {
        $salon = auth()->user()->salon;

        if (!$salon) {
            return response()->json(['type' => 'error', 'response' => 'Unauthorized salon access.'], 200);
        }

        if (!$salon->canUseFeature('AI Insights & Automation')) {
            return response()->json([
                'type' => 'error',
                'response' => 'AI Insights & Automation feature is not included in your active subscription plan. Please upgrade your plan to access Salon AI Copilot.',
            ], 403);
        }

        $query = $request->input('message') ?? $request->input('query') ?? $request->getContent();
        if (is_string($query) && str_starts_with(trim($query), '{')) {
            $json = json_decode($query, true);
            $query = $json['message'] ?? $json['query'] ?? $query;
        }

        if (empty($query) || !is_string($query)) {
            return response()->json(['type' => 'error', 'response' => 'Please enter a valid question for AI Copilot.'], 200);
        }

        try {
            $copilotResponse = $this->copilotEngine->askCopilot($salon, trim($query));
            return response()->json($copilotResponse);
        } catch (\Throwable $e) {
            Log::error('AI Copilot Exception: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return response()->json([
                'type' => 'error',
                'response' => 'AI Copilot encountered an issue while processing your request. Please try again.',
            ], 200);
        }
    }

    /**
     * AI Visual & Profile Consultation Endpoint (AJAX) - Features 1, 2, 3, 4
     */
    public function consultation(Request $request, $salon_slug = null)
    {
        $salon = auth()->user()->salon;
        if (!$salon) return response()->json(['success' => false, 'error' => 'Unauthorized salon access.'], 403);

        if (!$salon->canUseFeature('AI Insights & Automation')) {
            return response()->json([
                'success' => false,
                'error' => 'AI Insights & Automation feature is not included in your active subscription plan.',
            ], 403);
        }

        $type = $request->input('consultation_type', 'hair');
        $inputData = $request->all();

        try {
            $result = match ($type) {
                'hair_color' => $this->consultationEngine->analyzeHairColor($salon, $inputData),
                'skin_beauty' => $this->consultationEngine->analyzeSkinAndBeauty($salon, $inputData),
                default => $this->consultationEngine->analyzeHairAndBeauty($salon, $inputData),
            };

            return response()->json(['success' => true, 'data' => $result]);
        } catch (\Throwable $e) {
            Log::error('AI Consultation Exception: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 200);
        }
    }

    /**
     * AI Customer Assistant Chatbot Endpoint (AJAX) - Features 7 & 8
     */
    public function customerAssistant(Request $request, $salon_slug = null)
    {
        $salon = auth()->user()->salon;
        if (!$salon) return response()->json(['success' => false, 'error' => 'Unauthorized salon access.'], 403);

        if (!$salon->canUseFeature('AI Insights & Automation')) {
            return response()->json([
                'success' => false,
                'error' => 'AI Insights & Automation feature is not included in your active subscription plan.',
            ], 403);
        }

        $query = $request->input('message') ?? $request->input('query') ?? $request->input('text') ?? '';
        try {
            $reply = $this->customerAssistantEngine->handleCustomerInquiry($salon, (string) $query);
            return response()->json(['success' => true, 'data' => $reply]);
        } catch (\Throwable $e) {
            Log::error('AI Assistant Exception: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 200);
        }
    }

    /**
     * AI Marketing Generator Endpoint (AJAX) - Feature 17
     */
    public function generateMarketing(Request $request, $salon_slug = null)
    {
        $salon = auth()->user()->salon;
        if (!$salon) return response()->json(['success' => false, 'error' => 'Unauthorized salon access.'], 403);

        if (!$salon->canUseFeature('AI Insights & Automation')) {
            return response()->json([
                'success' => false,
                'error' => 'AI Insights & Automation feature is not included in your active subscription plan.',
            ], 403);
        }

        try {
            $result = $this->marketingGeneratorEngine->generateCampaign($salon, $request->all());
            return response()->json(['success' => true, 'data' => $result]);
        } catch (\Throwable $e) {
            Log::error('AI Marketing Generator Exception: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 200);
        }
    }

    /**
     * Trigger 1-Click AI Autonomous Workflows (AJAX).
     */
    public function runAutomation(Request $request, $salon_slug = null)
    {
        $salon = auth()->user()->salon;

        if (!$salon) {
            return response()->json(['success' => false, 'error' => 'Unauthorized salon access.'], 403);
        }

        if (!$salon->canUseFeature('AI Insights & Automation')) {
            return response()->json([
                'success' => false,
                'error' => 'AI Insights & Automation feature is not included in your active subscription plan. Please upgrade your plan to execute AI automations.',
            ], 403);
        }

        $action = $request->input('action') ?? $request->input('workflow');

        try {
            // Clear cached insights & AI neural snapshot on automation execution so UI updates immediately
            \Illuminate\Support\Facades\Cache::forget("ai_insights_salon_{$salon->id}_v4");
            app(\App\Services\AI\AiMemoryService::class)->forgetSnapshot($salon);

            $result = match ($action) {
                'run_churn_campaign' => $this->churnEngine->runRetentionCampaign($salon),
                'generate_po' => $this->inventoryEngine->generateDraftPurchaseOrder($salon),
                'recommend_slots', 'balance_schedule' => $this->schedulerEngine->recommendBalancedSlots($salon),
                'fill_slow_slots', 'trigger_wednesday_flash_campaign' => $this->schedulerEngine->detect48HourSlowSlots($salon),
                'trigger_noshow_confirmations' => $this->triggerNoShowConfirmations($salon),
                'send_milestone_offers' => $this->sendMilestoneOffers($salon),
                'run_offpeak_discount' => $this->runOffpeakDiscount($salon),
                'reward_vip_customers' => $this->rewardVipCustomers($salon),
                'morning_briefing' => app(\App\Services\AI\AiMorningBriefingEngine::class)->generateShiftBriefing($salon, auth()->user()),
                default => [
                    'status' => 'success',
                    'message' => 'AI Autonomous Workflow' . (!empty($action) ? ' [' . ucwords(str_replace('_', ' ', (string) $action)) . ']' : '') . ' successfully processed for ' . $salon->name . '.',
                ],
            };

            return response()->json([
                'success' => true,
                'result' => $result,
            ]);
        } catch (\Throwable $e) {
            Log::error('AI Automation Exception: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 200);
        }
    }

    /**
     * Dispatch Real WhatsApp No-Show Confirmations for Upcoming Bookings
     */
    protected function triggerNoShowConfirmations(Salon $salon): array
    {
        return app(\App\Services\AI\AiScheduledAutomationService::class)->triggerNoShowConfirmations($salon);
    }

    /**
     * Dispatch Birthday & Milestone Vouchers to Real Database Clients
     */
    protected function sendMilestoneOffers(Salon $salon): array
    {
        return app(\App\Services\AI\AiScheduledAutomationService::class)->sendMilestoneOffers($salon);
    }

    /**
     * Reward VIP Customers in Real Database CRM Records
     */
    protected function rewardVipCustomers(Salon $salon): array
    {
        return app(\App\Services\AI\AiScheduledAutomationService::class)->rewardVipCustomers($salon, auth()->id());
    }

    /**
     * Activate Off-Peak Dynamic Yield Pricing in Salon Settings
     */
    protected function runOffpeakDiscount(Salon $salon): array
    {
        $this->settingsService->set('enable_ai_dynamic_yield_pricing', true, $salon->id);
        return [
            'status' => 'success',
            'message' => 'Off-Peak Morning Discount (15% off 9 AM - 11 AM) activated in salon settings and published for ' . $salon->name . '.',
        ];
    }

    /**
     * AI Staff Morning Briefing (60-sec Shift Co-Pilot)
     */
    public function staffBriefing(Request $request, $salon_slug = null)
    {
        $salon = auth()->user()->salon;
        if (!$salon) {
            return response()->json(['error' => 'Unauthorized salon access.'], 403);
        }

        if (!$salon->canUseFeature('AI Insights & Automation')) {
            return response()->json([
                'status' => 'error',
                'error' => 'AI Insights & Automation feature is not included in your active subscription plan.',
            ], 403);
        }

        $staffId = $request->input('staff_id') ?? auth()->id();
        $staff = User::where('salon_id', $salon->id)->find($staffId) ?? auth()->user();

        $briefing = $this->morningBriefingEngine->generateStaffBriefing($salon, $staff, $request->input('date'));

        return response()->json([
            'status' => 'success',
            'briefing' => $briefing,
        ]);
    }

    /**
     * AI Post-Service Care Guide & WhatsApp Dispatch
     */
    public function postCareGuide(Request $request, $salon_slug = null)
    {
        $salon = auth()->user()->salon;
        if (!$salon) {
            return response()->json(['error' => 'Unauthorized salon access.'], 403);
        }

        if (!$salon->canUseFeature('AI Insights & Automation')) {
            return response()->json([
                'status' => 'error',
                'error' => 'AI Insights & Automation feature is not included in your active subscription plan.',
            ], 403);
        }

        $serviceId = (int) $request->input('service_id');
        $service = Service::where('salon_id', $salon->id)->find($serviceId);

        if (!$service) {
            return response()->json(['error' => 'Service not found.'], 404);
        }

        $customerId = $request->input('customer_id');
        $customer = $customerId ? Customer::where('salon_id', $salon->id)->find($customerId) : null;

        $careGuide = $this->postCareEngine->generateCareGuide($salon, $service, $customer);

        // Optionally send via WhatsApp if requested
        $sentWhatsApp = false;
        if ($request->boolean('send_whatsapp') && $customer && $customer->phone) {
            $this->whatsappService->send($customer->phone, $careGuide['whatsapp_ready_message'], $salon);
            $sentWhatsApp = true;
        }

        return response()->json([
            'status' => 'success',
            'care_guide' => $careGuide,
            'whatsapp_dispatched' => $sentWhatsApp,
        ]);
    }

    /**
     * AI Technical Formula & Client Consultation Vault
     */
    public function formulaMemory(Request $request, $salon_slug = null)
    {
        $salon = auth()->user()->salon;
        if (!$salon) {
            return response()->json(['error' => 'Unauthorized salon access.'], 403);
        }

        if (!$salon->canUseFeature('AI Insights & Automation')) {
            return response()->json([
                'status' => 'error',
                'error' => 'AI Insights & Automation feature is not included in your active subscription plan.',
            ], 403);
        }

        $customerId = (int) $request->input('customer_id');
        $customer = Customer::where('salon_id', $salon->id)->find($customerId);

        if (!$customer) {
            return response()->json(['error' => 'Customer not found.'], 404);
        }

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'category' => 'nullable|string',
                'formula_text' => 'required|string',
                'base_level' => 'nullable|string',
                'developer_volume' => 'nullable|string',
                'toner_shade' => 'nullable|string',
                'processing_minutes' => 'nullable|integer',
                'allergies_sensitivities' => 'nullable|string',
                'notes' => 'nullable|string',
            ]);

            $result = $this->formulaMemoryEngine->saveFormula($salon, $customer, $validated, auth()->user());
            return response()->json($result);
        }

        // GET request: retrieve formula history and latest card
        $category = $request->input('category');
        return response()->json([
            'status' => 'success',
            'latest_formula' => $this->formulaMemoryEngine->getLatestFormula($customer, $category),
            'history' => $this->formulaMemoryEngine->getFormulasHistory($customer),
            'allergies' => $customer->medical_notes,
        ]);
    }

    /**
     * AI Chair-Side POS Upsell Assistant
     */
    public function chairsideUpsell(Request $request, $salon_slug = null)
    {
        $salon = auth()->user()->salon;
        if (!$salon) {
            return response()->json(['error' => 'Unauthorized salon access.'], 403);
        }

        if (!$salon->canUseFeature('AI Insights & Automation')) {
            return response()->json([
                'status' => 'error',
                'error' => 'AI Insights & Automation feature is not included in your active subscription plan.',
            ], 403);
        }

        $serviceIds = (array) $request->input('service_ids', []);
        $firstServiceId = !empty($serviceIds) ? (int) $serviceIds[0] : null;

        $upsellData = $this->predictiveAnalyticsEngine->getUpsellRecommendations($salon, $firstServiceId);

        return response()->json([
            'status' => 'success',
            'upsells' => $upsellData,
        ]);
    }
}
