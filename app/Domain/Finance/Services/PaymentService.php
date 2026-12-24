<?php
namespace App\Domain\Finance\Services;

use App\Enums\PaymentStatus;

use App\Models\Payment;
use App\Models\Refund;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function record(
        Reservation $reservation,
        string $amount,
        string $currency,
        string $method,
        ?int $actor = null,
        ?string $transactionReference = null,
        ?string $notes = null,
    ): Payment {
        return DB::transaction(function () use ($reservation, $amount, $currency, $method, $actor, $transactionReference, $notes) {
            $lockedReservation = Reservation::query()->lockForUpdate()->findOrFail($reservation->id);

            if (bccomp($amount, '0', 2) <= 0) {
                throw ValidationException::withMessages(['amount' => 'Le montant doit être supérieur à zéro.']);
            }

            if ($currency !== $lockedReservation->currency_code) {
                throw ValidationException::withMessages([
                    'currency_code' => 'La devise du paiement doit correspondre à celle de la réservation.',
                ]);
            }

            $payments = Payment::query()
                ->where('reservation_id', $lockedReservation->id)
                ->where('status', 'paid')
                ->lockForUpdate()
                ->get(['id', 'amount']);

            $paidTotal = '0.00';
            foreach ($payments as $payment) {
                $paidTotal = bcadd($paidTotal, (string) $payment->amount, 2);
            }

            $paymentIds = $payments->pluck('id');
            $refundedTotal = $paymentIds->isEmpty()
                ? '0.00'
                : (string) Refund::query()
                    ->whereIn('payment_id', $paymentIds)
                    ->where('status', 'processed')
                    ->sum('amount');

            $netPaid = bcsub($paidTotal, $refundedTotal, 2);
            $remaining = bcsub((string) $lockedReservation->total_amount, $netPaid, 2);

            if (bccomp($amount, $remaining, 2) > 0) {
                throw ValidationException::withMessages([
                    'amount' => "Le paiement dépasse le solde restant ({$remaining} {$currency}).",
                ]);
            }

            return Payment::create([
                'reservation_id' => $lockedReservation->id,
                'payment_reference' => 'PAY-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'currency_code' => $currency,
                'amount' => $amount,
                'payment_method' => $method,
                'transaction_reference' => $transactionReference,
                'status' => PaymentStatus::PAID->value,
                'paid_at' => now(),
                'received_by' => $actor,
                'notes' => $notes,
            ]);
        }, 3);
    }

    public function refund(Payment $payment, string $amount, string $reason, ?int $actor = null): Refund
    {
        return DB::transaction(function () use ($payment, $amount, $reason, $actor) {
            $locked = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($locked->status !== 'paid') {
                throw ValidationException::withMessages(['payment' => 'Seul un paiement confirmé peut être remboursé.']);
            }

            $alreadyRefunded = (string) Refund::query()
                ->where('payment_id', $locked->id)
                ->whereIn('status', ['pending', 'processed'])
                ->sum('amount');

            if (bccomp($amount, '0', 2) <= 0
                || bccomp(bcadd($alreadyRefunded, $amount, 2), (string) $locked->amount, 2) > 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Le remboursement dépasse le solde remboursable.',
                ]);
            }

            return Refund::create([
                'payment_id' => $locked->id,
                'amount' => $amount,
                'reason' => $reason,
                'status' => 'processed',
                'refunded_at' => now(),
                'processed_by' => $actor,
            ]);
        }, 3);
    }
}
