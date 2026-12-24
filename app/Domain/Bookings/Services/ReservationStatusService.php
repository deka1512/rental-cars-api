<?php
namespace App\Domain\Bookings\Services;

use App\Enums\ReservationStatus;

use App\Domain\Fleet\Services\VehicleAvailabilityService;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationStatusService
{
    private const TRANSITIONS = [
        'request_received' => ['quoted', 'awaiting_deposit', 'confirmed', 'rejected', 'cancelled'],
        'quoted' => ['awaiting_deposit', 'confirmed', 'rejected', 'cancelled'],
        'awaiting_deposit' => ['confirmed', 'rejected', 'cancelled'],
        'confirmed' => ['in_progress', 'cancelled'],
        'in_progress' => ['completed', 'overdue'],
        'overdue' => ['completed'],
        'completed' => [], 'cancelled' => [], 'rejected' => [],
    ];

    public function __construct(private VehicleAvailabilityService $availability) {}

    public function transition(Reservation $reservation, string $next, ?int $actor = null, ?string $reason = null): Reservation
    {
        return DB::transaction(function () use ($reservation, $next, $actor, $reason) {
            $locked = Reservation::query()->lockForUpdate()->findOrFail($reservation->id);

            if (! ReservationStatus::tryFrom($next) || ! in_array($next, self::TRANSITIONS[$locked->status] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => "Transition interdite {$locked->status} → {$next}.",
                ]);
            }

            // These two states reserve the vehicle; availability must be checked again
            // immediately before the state transition, not only when the request is created.
            if (in_array($next, ['awaiting_deposit', 'confirmed'], true)) {
                $items = $locked->vehicles()->with('vehicle')->get();

                foreach ($items as $item) {
                    $vehicle = Vehicle::query()->lockForUpdate()->findOrFail($item->vehicle_id);
                    $this->availability->assertAvailable(
                        $vehicle,
                        $locked->starts_at,
                        $locked->ends_at,
                        $locked->id,
                    );
                }
            }

            $previous = $locked->status;
            $locked->status = $next;

            if ($next === 'confirmed') {
                $locked->confirmed_at = now();
            }

            $locked->save();
            $locked->statusHistories()->create([
                'from_status' => $previous,
                'to_status' => $next,
                'reason' => $reason,
                'changed_by' => $actor,
                'changed_at' => now(),
            ]);

            return $locked->refresh();
        }, 3);
    }
}
