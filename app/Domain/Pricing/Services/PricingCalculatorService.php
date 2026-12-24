<?php
namespace App\Domain\Pricing\Services;

use App\Enums\BillingUnit;

use App\Models\Vehicle;
use App\Models\VehiclePricingRule;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class PricingCalculatorService
{
    public function quote(
        Vehicle $vehicle,
        string $rentalMode,
        Carbon $startsAt,
        Carbon $endsAt,
        string $billingUnit = 'day',
        int $periodDuration = 1,
        array $extraIds = [],
    ): array {
        $rule = VehiclePricingRule::query()
            ->with(['periods', 'extras'])
            ->where('vehicle_id', $vehicle->id)
            ->where('rental_mode', $rentalMode)
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('valid_from')->orWhereDate('valid_from', '<=', $startsAt))
            ->where(fn ($query) => $query->whereNull('valid_until')->orWhereDate('valid_until', '>=', $startsAt))
            ->orderByDesc('is_default')
            ->first();

        if (! $rule) {
            throw ValidationException::withMessages(['pricing' => 'Aucune grille tarifaire active pour ce véhicule et ce mode.']);
        }

        $period = $rule->periods->first(
            fn ($item) => $item->billing_unit === $billingUnit && (int) $item->duration === $periodDuration
        );

        if (! $period) {
            throw ValidationException::withMessages(['pricing' => 'Aucun tarif ne correspond à cette unité de facturation.']);
        }

        if (! BillingUnit::tryFrom($billingUnit)) {\n            throw ValidationException::withMessages(['billing_unit' => 'Unité de facturation inconnue.']);\n        }\n\n        $minutes = max(1, $startsAt->diffInMinutes($endsAt));
        $unitMinutes = match ($billingUnit) {
            'hour' => 60,
            'half_day' => 720,
            'day', 'night' => 1440,
            'week' => 10080,
            'month' => 43200,
            default => throw ValidationException::withMessages(['billing_unit' => 'Unité de facturation inconnue.']),
        };
        $billableUnits = (int) ceil($minutes / $unitMinutes);

        if ($billableUnits < (int) $period->minimum_duration) {
            throw ValidationException::withMessages(['duration' => 'La durée minimale de location pour ce tarif n’est pas atteinte.']);
        }

        $periodCount = (int) ceil($billableUnits / $periodDuration);
        $baseAmount = bcmul((string) $period->base_price, (string) $periodCount, 2);
        $includedKilometers = $period->included_kilometers === null
            ? null
            : (int) $period->included_kilometers * $periodCount;

        $extras = $rule->extras->where('is_active', true)
            ->filter(fn ($extra) => $extra->is_mandatory || in_array($extra->id, $extraIds, true));

        $extrasAmount = '0.00';
        $extraSnapshot = [];
        foreach ($extras as $extra) {
            $quantity = match ($extra->pricing_type) {
                'per_day' => (int) ceil($minutes / 1440),
                'per_hour' => (int) ceil($minutes / 60),
                default => 1,
            };
            $lineTotal = bcmul((string) $extra->price, (string) $quantity, 2);
            $extrasAmount = bcadd($extrasAmount, $lineTotal, 2);
            $extraSnapshot[] = $extra->only(['id', 'name', 'pricing_type', 'price']) + [
                'quantity' => $quantity,
                'line_total' => $lineTotal,
            ];
        }

        return [
            'currency_code' => $rule->currency_code,
            'pricing_rule_id' => $rule->id,
            'base_amount' => $baseAmount,
            'extras_amount' => $extrasAmount,
            'total_amount' => bcadd($baseAmount, $extrasAmount, 2),
            'included_kilometers' => $includedKilometers,
            'snapshot' => [
                'rule' => $rule->only(['id', 'name', 'rental_mode', 'currency_code']),
                'period' => $period->only([
                    'billing_unit', 'duration', 'base_price', 'included_kilometers',
                    'extra_kilometer_price', 'extra_hour_price', 'minimum_duration',
                ]) + [
                    'billable_units' => $billableUnits,
                    'period_count' => $periodCount,
                    'calculated_base_amount' => $baseAmount,
                ],
                'extras' => $extraSnapshot,
                'calculated_at' => now()->toISOString(),
            ],
        ];
    }
}
