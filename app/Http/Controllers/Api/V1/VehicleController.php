<?php
namespace App\Http\Controllers\Api\V1;

use App\Domain\Fleet\Services\VehicleStatusService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\VehiclePublicResource;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['rental_mode' => 'nullable|in:with_driver,self_drive']);
        $query = Vehicle::with(['model.brand', 'model.category', 'photos'])
            ->where('is_published', true)
            ->when($request->filled('rental_mode'), function ($query) use ($request) {
                $column = $request->input('rental_mode') === 'with_driver' ? 'has_driver_option' : 'self_drive_allowed';
                $query->where($column, true);
            });

        return VehiclePublicResource::collection($query->latest()->paginate(min((int) $request->input('per_page', 15), 100)));
    }

    public function show(Vehicle $vehicle)
    {
        abort_unless($vehicle->is_published, 404);

        return new VehiclePublicResource($vehicle->load(['model.brand', 'model.category', 'photos']));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_model_id' => 'required|exists:vehicle_models,id',
            'internal_code' => 'required|string|max:40|unique:vehicles',
            'registration_number' => 'required|string|max:30|unique:vehicles',
            'vin' => 'nullable|string|max:80|unique:vehicles',
            'year' => 'nullable|integer|min:1950',
            'color' => 'nullable|string|max:50',
            'seats' => 'required|integer|min:1|max:100',
            'transmission' => 'nullable|in:manual,automatic',
            'fuel_type' => 'nullable|in:petrol,diesel,hybrid,electric,lpg',
            'current_mileage' => 'nullable|integer|min:0',
            'operational_status' => 'nullable|in:available,rented,maintenance,unavailable',
            'has_driver_option' => 'boolean',
            'self_drive_allowed' => 'boolean',
            'is_published' => 'boolean',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
        ]);

        return response()->json(['data' => Vehicle::create($data)->load('model.brand')], 201);
    }

    public function update(Request $request, Vehicle $vehicle, VehicleStatusService $statuses)
    {
        $data = $request->validate([
            'vehicle_model_id' => 'sometimes|exists:vehicle_models,id',
            'internal_code' => ['sometimes', 'string', Rule::unique('vehicles')->ignore($vehicle->id)],
            'registration_number' => ['sometimes', 'string', Rule::unique('vehicles')->ignore($vehicle->id)],
            'vin' => ['nullable', Rule::unique('vehicles')->ignore($vehicle->id)],
            'year' => 'nullable|integer|min:1950',
            'color' => 'nullable|string|max:50',
            'seats' => 'sometimes|integer|min:1|max:100',
            'transmission' => 'nullable|in:manual,automatic',
            'fuel_type' => 'nullable|in:petrol,diesel,hybrid,electric,lpg',
            'current_mileage' => 'sometimes|integer|min:0',
            'operational_status' => 'sometimes|in:available,rented,maintenance,unavailable',
            'has_driver_option' => 'boolean',
            'self_drive_allowed' => 'boolean',
            'is_published' => 'boolean',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
        ]);

        $newStatus = $data['operational_status'] ?? null;
        unset($data['operational_status']);
        $vehicle->update($data);

        if ($newStatus !== null && $newStatus !== $vehicle->operational_status) {
            $vehicle = $statuses->change($vehicle, $newStatus, $request->user()->id, 'Modification depuis la fiche véhicule.');
        }

        return response()->json(['data' => $vehicle->refresh()]);
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return response()->json(['message' => 'Véhicule archivé.']);
    }
}
