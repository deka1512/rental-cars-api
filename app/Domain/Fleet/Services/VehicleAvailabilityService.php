<?php
namespace App\Domain\Fleet\Services;

use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class VehicleAvailabilityService
{
    private const BLOCKING_STATUSES = ['confirmed', 'in_progress', 'overdue', 'awaiting_deposit'];

    public function isAvailable(Vehicle $vehicle, Carbon $startsAt, Carbon $endsAt, ?int $ignoreReservationId = null): bool
    {
        if (!$startsAt->lt($endsAt) || $vehicle->operational_status !== 'available') {
            return false;
        }

        $hasBooking = Reservation::query()
            ->whereIn('status', self::BLOCKING_STATUSES)
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->whereHas('vehicles', fn ($query) => $query->where('vehicle_id', $vehicle->id))
            ->when($ignoreReservationId, fn ($query) => $query->where('id', '!=', $ignoreReservationId))
            ->exists();

        $hasBlockout = $vehicle->blockouts()
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();

        return !$hasBooking && !$hasBlockout;
    }

    public function assertAvailable(Vehicle $vehicle, Carbon $startsAt, Carbon $endsAt, ?int $ignoreReservationId = null): void
    {
        if (!$this->isAvailable($vehicle, $startsAt, $endsAt, $ignoreReservationId)) {
            throw ValidationException::withMessages([
                'vehicle_id' => "Le véhicule {$vehicle->registration_number} n'est pas disponible sur cette période.",
            ]);
        }
    }
}
