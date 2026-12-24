<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::query()->with(['model.brand', 'model.category', 'photos'])
            ->where('is_published', true)
            ->when($request->filled('rental_mode'), function ($query) use ($request) {
                $column = $request->input('rental_mode') === 'with_driver' ? 'has_driver_option' : 'self_drive_allowed';
                $query->where($column, true);
            });

        return response()->json($query->latest()->paginate(min((int) $request->input('per_page', 15), 100)));
    }

    public function show(Vehicle $vehicle)
    {
        abort_unless($vehicle->is_published, 404);
        $vehicle->load(['model.brand', 'model.category', 'photos']);

        return response()->json(['data' => [
            'id' => $vehicle->id, 'registration_number' => $vehicle->registration_number,
            'year' => $vehicle->year, 'color' => $vehicle->color, 'seats' => $vehicle->seats,
            'transmission' => $vehicle->transmission, 'fuel_type' => $vehicle->fuel_type,
            'has_driver_option' => $vehicle->has_driver_option, 'self_drive_allowed' => $vehicle->self_drive_allowed,
            'description' => $vehicle->description, 'features' => $vehicle->features,
            'model' => $vehicle->model, 'photos' => $vehicle->photos,
        ]]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_model_id' => 'required|exists:vehicle_models,id',
            'internal_code' => 'required|string|max:40|unique:vehicles',
            'registration_number' => 'required|string|max:30|unique:vehicles',
            'vin' => 'nullable|string|max:80|unique:vehicles', 'year' => 'nullable|integer|min:1950',
            'color' => 'nullable|string|max:50', 'seats' => 'required|integer|min:1|max:100',
            'transmission' => 'nullable|in:manual,automatic', 'fuel_type' => 'nullable|in:petrol,diesel,hybrid,electric,lpg',
            'current_mileage' => 'nullable|integer|min:0', 'operational_status' => 'nullable|in:available,rented,maintenance,unavailable',
            'has_driver_option' => 'boolean', 'self_drive_allowed' => 'boolean', 'is_published' => 'boolean',
            'description' => 'nullable|string', 'features' => 'nullable|array',
        ]);

        return response()->json(['data' => Vehicle::create($data)->load('model.brand')], 201);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'vehicle_model_id' => 'sometimes|exists:vehicle_models,id',
            'internal_code' => ['sometimes', 'string', Rule::unique('vehicles')->ignore($vehicle->id)],
            'registration_number' => ['sometimes', 'string', Rule::unique('vehicles')->ignore($vehicle->id)],
            'vin' => ['nullable', Rule::unique('vehicles')->ignore($vehicle->id)],
            'year' => 'nullable|integer|min:1950', 'color' => 'nullable|string|max:50',
            'seats' => 'sometimes|integer|min:1|max:100', 'transmission' => 'nullable|in:manual,automatic',
            'fuel_type' => 'nullable|in:petrol,diesel,hybrid,electric,lpg',
            'current_mileage' => 'sometimes|integer|min:0',
            'operational_status' => 'sometimes|in:available,rented,maintenance,unavailable',
            'has_driver_option' => 'boolean', 'self_drive_allowed' => 'boolean', 'is_published' => 'boolean',
            'description' => 'nullable|string', 'features' => 'nullable|array',
        ]);
        $vehicle->update($data);
        return response()->json(['data' => $vehicle->refresh()]);
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return response()->json(['message' => 'Véhicule archivé.']);
    }
}
