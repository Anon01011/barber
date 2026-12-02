<?php

namespace App\Services\AI;

use App\Models\Salon;
use App\Models\Service;
use App\Models\Customer;
use App\Models\InventoryItem;
use Carbon\Carbon;

class AiPostServiceCareEngine
{
    /**
     * Generate customized post-service care guide and WhatsApp message.
     */
    public function generateCareGuide(Salon $salon, Service $service, ?Customer $customer = null): array
    {
        $srvName = strtolower($service->name);
        $clientName = $customer ? $customer->name : 'Valued Client';

        // Categorize treatment type
        $treatmentType = 'general';
        $careTips = [];
        $recommendedTouchupWeeks = 4;

        if (str_contains($srvName, 'keratin') || str_contains($srvName, 'straighten') || str_contains($srvName, 'smoothen') || str_contains($srvName, 'كيراتين')) {
            $treatmentType = 'keratin_treatment';
            $careTips = [
                'Do not wash or wet your hair for at least 48 to 72 hours.',
                'Avoid tying your hair with tight elastic bands or clips to prevent creases.',
                'Always wash with sulfate-free and sodium chloride-free shampoo to maintain smoothness.',
                'Sleep on a silk or satin pillowcase to reduce friction.',
            ];
            $recommendedTouchupWeeks = 12;
        } elseif (str_contains($srvName, 'color') || str_contains($srvName, 'balayage') || str_contains($srvName, 'highlight') || str_contains($srvName, 'dye') || str_contains($srvName, 'bleach') || str_contains($srvName, 'صبغة')) {
            $treatmentType = 'hair_color';
            $careTips = [
                'Wait 48 hours before your first hair wash to allow cuticles to seal the color pigment.',
                'Wash with lukewarm or cool water; hot water strips color vibrancy quickly.',
                'Use a UV-protectant color-safe leave-in conditioner when going outside.',
                'Apply a deep moisture hair mask once a week to restore hair hydration.',
            ];
            $recommendedTouchupWeeks = 6;
        } elseif (str_contains($srvName, 'beard') || str_contains($srvName, 'shave') || str_contains($srvName, 'mustache') || str_contains($srvName, 'حلاقة') || str_contains($srvName, 'ذقن') || str_contains($srvName, 'لحية')) {
            $treatmentType = 'beard_grooming';
            $careTips = [
                'Apply an alcohol-free soothing aftershave balm to calm razor irritation.',
                'Massage 3-4 drops of natural beard oil daily to nourish the skin underneath.',
                'Brush with a boar-bristle brush to distribute natural oils evenly and train growth direction.',
            ];
            $recommendedTouchupWeeks = 2;
        } elseif (str_contains($srvName, 'facial') || str_contains($srvName, 'cleanup') || str_contains($srvName, 'peel') || str_contains($srvName, 'skin') || str_contains($srvName, 'بشرة')) {
            $treatmentType = 'facial_skincare';
            $careTips = [
                'Do not touch or pick your facial skin today to prevent bacterial inflammation.',
                'Avoid direct sun exposure and apply a broad-spectrum mineral SPF 50 sunscreen daily.',
                'Skip heavy makeup, foundation, and exfoliants (AHA/BHA/Retinol) for the next 24 to 48 hours.',
                'Drink plenty of water and apply a gentle hyaluronic acid or ceramide moisturizer.',
            ];
            $recommendedTouchupWeeks = 4;
        } else { // Haircut / Trim
            $treatmentType = 'haircut_styling';
            $careTips = [
                'Use a matte clay or water-soluble pomade for effortless daily styling.',
                'Rinse with cool water at the end of showers to seal the hair shaft.',
                'Schedule your next maintenance trim to keep the silhouette and fade sharp.',
            ];
            $recommendedTouchupWeeks = (strtolower((string) $salon->business_type) === 'barber') ? 2 : 4;
        }

        // Match a real retail inventory product for this care regimen
        $retailProduct = InventoryItem::where('salon_id', $salon->id)
            ->where('is_active', true)
            ->where('quantity_in_stock', '>', 0)
            ->get()
            ->first(function ($item) use ($treatmentType) {
                $n = strtolower($item->name);
                if ($treatmentType === 'hair_color') {
                    return str_contains($n, 'color') || str_contains($n, 'shampoo') || str_contains($n, 'mask');
                }
                if ($treatmentType === 'keratin_treatment') {
                    return str_contains($n, 'sulfate-free') || str_contains($n, 'sulfate free') || str_contains($n, 'keratin') || str_contains($n, 'serum');
                }
                if ($treatmentType === 'facial_skincare') {
                    return str_contains($n, 'sunscreen') || str_contains($n, 'moisturizer') || str_contains($n, 'clean');
                }
                if ($treatmentType === 'beard_grooming') {
                    return str_contains($n, 'beard') || str_contains($n, 'oil') || str_contains($n, 'balm');
                }
                return str_contains($n, 'clay') || str_contains($n, 'wax') || str_contains($n, 'pomade') || str_contains($n, 'spray');
            });

        $nextVisitDate = Carbon::today()->addWeeks($recommendedTouchupWeeks)->format('M d, Y');

        $whatsappMessage = "Hello {$clientName}! Thank you for visiting **{$salon->name}** today for your **{$service->name}**.\n\n"
            . "✨ **Expert Post-Service Care Tips**:\n";
        foreach ($careTips as $i => $tip) {
            $whatsappMessage .= ($i + 1) . ". {$tip}\n";
        }
        if ($retailProduct) {
            $whatsappMessage .= "\n🧴 **Recommended Aftercare Product**: " . $retailProduct->name . " (" . format_currency($retailProduct->selling_price) . ").\n";
        }
        $whatsappMessage .= "\n📅 **Recommended Next Refresh Date**: Around **{$nextVisitDate}**.\n"
            . "Feel free to message us anytime to reserve your chair!";

        return [
            'treatment_type' => $treatmentType,
            'service_name' => $service->name,
            'customer_name' => $clientName,
            'care_tips' => $careTips,
            'recommended_touchup_weeks' => $recommendedTouchupWeeks,
            'recommended_next_visit' => $nextVisitDate,
            'recommended_product' => $retailProduct ? [
                'name' => $retailProduct->name,
                'price' => format_currency($retailProduct->selling_price),
            ] : null,
            'whatsapp_ready_message' => $whatsappMessage,
        ];
    }
}
