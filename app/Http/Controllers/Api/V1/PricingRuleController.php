<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\VehiclePricingRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PricingRuleController extends Controller
{
    public function index(Request $request)
    {
        $query = VehiclePricingRule::with(['vehicle.model.brand', 'periods', 'extras'])
            ->when($request->filled('vehicle_id'), fn ($query) => $query->where('vehicle_id', $request->vehicle_id))
            ->when($request->filled('rental_mode'), fn ($query) => $query->where('rental_mode', $request->rental_mode));

        return response()->json($query->latest()->paginate(min((int) $request->input('per_page', 15), 100)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'name' => 'required|string|max:120',
            'rental_mode' => 'required|in:with_driver,self_drive',
            'currency_code' => 'required|exists:currencies,code',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_default' => 'boolean',
            'periods' => 'required|array|min:1',
            'periods.*.billing_unit' => 'required|in:hour,half_day,day,night,week,month',
            'periods.*.duration' => 'required|integer|min:1',
            'periods.*.base_price' => 'required|numeric|min:0.01',
            'periods.*.included_kilometers' => 'nullable|integer|min:0',
            'periods.*.extra_kilometer_price' => 'nullable|numeric|min:0',
            'periods.*.extra_hour_price' => 'nullable|numeric|min:0',
            'periods.*.minimum_duration' => 'nullable|integer|min:1',
            'extras' => 'nullable|array',
            'extras.*.name' => 'required|string|max:120',
            'extras.*.description' => 'nullable|string',
            'extras.*.pricing_type' => 'required|in:fixed,per_day,per_hour',
            'extras.*.price' => 'required|numeric|min:0',
            'extras.*.is_mandatory' => 'boolean',
        ]);

        $rule = DB::transaction(function () use ($data) {
            $periods = $data['periods'];
            $extras = $data['extras'] ?? [];
            unset($data['periods'], $data['extras']);

            if ($data['is_default'] ?? false) {
                VehiclePricingRule::where('vehicle_id', $data['vehicle_id'])
                    ->where('rental_mode', $data['rental_mode'])
                    ->update(['is_default' => false]);
            }

            $rule = VehiclePricingRule::create($data + ['is_active' => true]);
            foreach ($periods as $period) $rule->periods()->create($period);
            foreach ($extras as $extra) $rule->extras()->create($extra + ['is_active' => true]);

            return $rule;
        });

        return response()->json(['data' => $rule->load(['vehicle.model.brand', 'periods', 'extras'])], 201);
    }

    public function show(VehiclePricingRule $pricingRule)
    {
        return response()->json(['data' => $pricingRule->load(['vehicle.model.brand', 'periods', 'extras'])]);
    }

    public function update(Request $request, VehiclePricingRule $pricingRule)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:120',
            'currency_code' => 'sometimes|exists:currencies,code',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($data, $pricingRule) {
            if ($data['is_default'] ?? false) {
                VehiclePricingRule::where('vehicle_id', $pricingRule->vehicle_id)
                    ->where('rental_mode', $pricingRule->rental_mode)
                    ->where('id', '!=', $pricingRule->id)
                    ->update(['is_default' => false]);
            }
            $pricingRule->update($data);
        });

        return response()->json(['data' => $pricingRule->refresh()->load(['periods', 'extras'])]);
    }

    public function destroy(VehiclePricingRule $pricingRule)
    {
        $pricingRule->update(['is_active' => false, 'is_default' => false]);

        return response()->json(['message' => 'Grille tarifaire désactivée.']);
    }
}
