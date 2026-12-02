<?php

namespace App\Console\Commands;

use App\Models\Salon;
use App\Services\AI\AiScheduledAutomationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RunAiScheduledAutomationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ai:run-automations {--action=all : The action: retention, birthday, noshow, vip, slow_slots, or all}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Execute scheduled AI background workflows (Customer retention campaign, birthday vouchers, appointment confirmations, VIP bonuses).';

    /**
     * Execute the console command.
     */
    public function handle(AiScheduledAutomationService $automationService)
    {
        $action = $this->option('action') ?? 'all';
        $this->info("Starting AI Scheduled Automation for action: [{$action}]...");

        $salons = Salon::where('is_active', true)->get();
        $this->info("Found {$salons->count()} active salons.");
        $hasFailure = false;

        foreach ($salons as $salon) {
            $this->line("Processing salon: {$salon->name} (ID: {$salon->id})...");

            if (!$salon->canUseFeature('AI Insights & Automation')) {
                $this->line("  [Skipped] AI Insights & Automation feature is not included in the active subscription plan for {$salon->name}.");
                continue;
            }

            try {
                if ($action === 'all' || $action === 'noshow') {
                    $res = $automationService->triggerNoShowConfirmations($salon);
                    $this->info("  [No-Show Confirmations] {$res['message']}");
                }

                if ($action === 'all' || $action === 'birthday') {
                    $res = $automationService->sendMilestoneOffers($salon);
                    $this->info("  [Birthday/Anniversary] {$res['message']}");
                }

                if ($action === 'all' || $action === 'retention') {
                    $res = $automationService->runRetentionCampaign($salon);
                    $msg = $res['message'] ?? 'Retention campaign executed.';
                    $this->info("  [Retention Campaign] {$msg}");
                }

                if ($action === 'all' || $action === 'slow_slots') {
                    $res = $automationService->run48HourSlowSlotFiller($salon);
                    $this->info("  [48-Hour Slow Slot Filler] {$res['message']}");
                }

                if ($action === 'vip') {
                    $res = $automationService->rewardVipCustomers($salon);
                    $this->info("  [VIP Rewards] {$res['message']}");
                }
            } catch (\Throwable $e) {
                $hasFailure = true;
                Log::error("AI Scheduled Automation error for salon {$salon->id}: " . $e->getMessage());
                $this->error("  Error for salon {$salon->id}: " . $e->getMessage());
            }
        }

        $this->info("AI Scheduled Automations execution finished.");
        return $hasFailure ? \Illuminate\Console\Command::FAILURE : \Illuminate\Console\Command::SUCCESS;
    }
}
