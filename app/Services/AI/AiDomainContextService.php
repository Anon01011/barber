<?php

namespace App\Services\AI;

use App\Models\Salon;
use App\Services\SettingsService;
use Illuminate\Support\Facades\Log;

class AiDomainContextService
{
    protected SettingsService $settingsService;

    public function __construct(SettingsService $settingsService)
    {
        $this->settingsService = $settingsService;
    }

    /**
     * Initialize AI settings and domain-specific profiles for a newly registered or created salon.
     */
    public function initializeTenantAiProfile(Salon $salon): void
    {
        $businessType = strtolower($salon->business_type ?? 'salon');
        if (!in_array($businessType, ['barber', 'salon', 'both'])) {
            $businessType = 'salon';
        }

        // Domain-specific return cadence & defaults
        $defaultCadence = match ($businessType) {
            'barber' => 18, // Barber clients return every ~18 days for fades/beards
            'salon' => 35,  // Salon clients return every ~35 days for colors/cuts
            'both' => 24,   // Blended average
        };

        $profileConfig = [
            'ai_business_persona' => $businessType,
            'ai_default_cadence_days' => $defaultCadence,
            'ai_thinking_process_visible' => true,
            'ai_48h_filler_enabled' => true,
            'ai_no_show_shield_enabled' => true,
            'ai_inventory_auto_po_enabled' => true,
            'ai_post_care_whatsapp_enabled' => true,
            'ai_cadence_rebooking_enabled' => true,
            'ai_formula_vault_enabled' => ($businessType !== 'barber'), // Disabled for pure barbershops
        ];

        foreach ($profileConfig as $key => $val) {
            $this->settingsService->set($key, $val, false, $salon->id);
        }

        Log::info("AI Domain Profile initialized for salon {$salon->name} (ID: {$salon->id}) as {$businessType}");
    }

    /**
     * Get domain metadata, vocabulary, and feature flags for a salon.
     */
    public function getDomainContext(Salon $salon): array
    {
        $businessType = strtolower($salon->business_type ?? 'salon');
        if (!in_array($businessType, ['barber', 'salon', 'both'])) {
            $businessType = 'salon';
        }

        $formulaVaultEnabled = (bool) $this->settingsService->get(
            'ai_formula_vault_enabled',
            $businessType !== 'barber',
            $salon->id
        );

        $defaultCadence = (int) $this->settingsService->get(
            'ai_default_cadence_days',
            $businessType === 'barber' ? 18 : 35,
            $salon->id
        );

        return [
            'business_type' => $businessType,
            'is_barber' => $businessType === 'barber',
            'is_salon' => $businessType === 'salon',
            'is_hybrid' => $businessType === 'both',
            'formula_vault_enabled' => $formulaVaultEnabled,
            'default_cadence_days' => $defaultCadence,
            'staff_noun' => match ($businessType) {
                'barber' => 'Barber',
                'salon' => 'Stylist',
                'both' => 'Barber / Stylist',
            },
            'primary_service_terms' => match ($businessType) {
                'barber' => ['Skin Fade', 'Beard Trim', 'Line Up', 'Hot Towel Shave', 'Buzz Cut'],
                'salon' => ['Balayage', 'Hair Color', 'Highlights', 'Blowout', 'Keratin Treatment', 'Facial'],
                'both' => ['Haircut', 'Fade', 'Color', 'Beard Trim', 'Blowout', 'Treatment'],
            },
            'speed_checkout' => $businessType === 'barber',
        ];
    }
}
