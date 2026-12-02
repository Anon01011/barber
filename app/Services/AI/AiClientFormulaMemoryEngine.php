<?php

namespace App\Services\AI;

use App\Models\Salon;
use App\Models\Customer;
use App\Models\User;
use Carbon\Carbon;

class AiClientFormulaMemoryEngine
{
    /**
     * Save technical formula and consultation memory for a client.
     */
    public function saveFormula(Salon $salon, Customer $customer, array $formulaData, ?User $stylist = null): array
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($customer, $formulaData, $stylist) {
            $lockedCustomer = Customer::where('id', $customer->id)->lockForUpdate()->firstOrFail();

            $customFields = is_array($lockedCustomer->custom_fields) 
                ? $lockedCustomer->custom_fields 
                : (json_decode($lockedCustomer->custom_fields ?? '[]', true) ?: []);

            $formulas = $customFields['technical_formulas'] ?? [];

            $record = [
                'id' => uniqid('form_'),
                'category' => $formulaData['category'] ?? 'hair_color',
                'formula_text' => $formulaData['formula_text'] ?? '',
                'base_level' => $formulaData['base_level'] ?? null,
                'developer_volume' => $formulaData['developer_volume'] ?? null,
                'toner_shade' => $formulaData['toner_shade'] ?? null,
                'processing_minutes' => (int) ($formulaData['processing_minutes'] ?? 30),
                'allergies_sensitivities' => $formulaData['allergies_sensitivities'] ?? null,
                'notes' => $formulaData['notes'] ?? null,
                'stylist_name' => $stylist ? $stylist->name : ($formulaData['stylist_name'] ?? 'Senior Stylist'),
                'recorded_at' => Carbon::now()->toDateTimeString(),
            ];

            // Prepend latest formula
            array_unshift($formulas, $record);

            // Keep last 25 historical formulas
            if (count($formulas) > 25) {
                $formulas = array_slice($formulas, 0, 25);
            }

            $customFields['technical_formulas'] = $formulas;
            $lockedCustomer->custom_fields = $customFields;

            // If allergies or medical notes provided, also update medical_notes
            if (!empty($formulaData['allergies_sensitivities'])) {
                $existingNotes = $lockedCustomer->medical_notes ? $lockedCustomer->medical_notes . " | " : "";
                $lockedCustomer->medical_notes = trim($existingNotes . "Allergy Alert: " . $formulaData['allergies_sensitivities']);
            }

            $lockedCustomer->save();
            $customer->custom_fields = $lockedCustomer->custom_fields;
            $customer->medical_notes = $lockedCustomer->medical_notes;

            return [
                'status' => 'success',
                'message' => 'Technical formulation and client memory card saved successfully.',
                'formula' => $record,
                'total_formulas_recorded' => count($formulas),
            ];
        });
    }

    /**
     * Get the latest technical formula card for a client.
     */
    public function getLatestFormula(Customer $customer, ?string $category = null): ?array
    {
        $customFields = is_array($customer->custom_fields) 
            ? $customer->custom_fields 
            : (json_decode($customer->custom_fields ?? '[]', true) ?: []);

        $formulas = $customFields['technical_formulas'] ?? [];

        if (empty($formulas)) {
            return null;
        }

        if ($category) {
            foreach ($formulas as $f) {
                if (($f['category'] ?? '') === $category) {
                    return $f;
                }
            }
            return null;
        }

        return $formulas[0] ?? null;
    }

    /**
     * Get entire technical formula history for a client.
     */
    public function getFormulasHistory(Customer $customer): array
    {
        $customFields = is_array($customer->custom_fields) 
            ? $customer->custom_fields 
            : (json_decode($customer->custom_fields ?? '[]', true) ?: []);

        return $customFields['technical_formulas'] ?? [];
    }
}
