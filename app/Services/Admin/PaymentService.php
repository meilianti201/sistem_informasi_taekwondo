<?php

namespace App\Services\Admin;

use App\Models\{Payment, AthleteDue};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class PaymentService
{

    public function store(array $data, int $recorderId): Payment
    {
        return DB::transaction(function () use ($data, $recorderId) {
            /** @var AthleteDue $due */
            $due = AthleteDue::lockForUpdate()->findOrFail($data['athlete_due_id']);

            $payment = Payment::create([
                'athlete_due_id' => $due->id,
                'paid_amount' => (int) $data['paid_amount'],
                'paid_at' => $data['paid_at'],
                'method' => $data['method'] ?? null,
                'reference' => $data['reference'] ?? null,
                'recorded_by' => $recorderId,
            ]);

            $this->refreshDueStatus($due);

            return $payment;
        });
    }


    public function update(Payment $payment, array $data): Payment
    {
        return DB::transaction(function () use ($payment, $data) {
            $payment->update([
                'paid_amount' => (int) $data['paid_amount'],
                'paid_at' => $data['paid_at'],
                'method' => $data['method'] ?? null,
                'reference' => $data['reference'] ?? null,
            ]);

            /** @var AthleteDue $due */
            $due = AthleteDue::lockForUpdate()->findOrFail($payment->athlete_due_id);
            $this->refreshDueStatus($due);

            return $payment;
        });
    }

    protected function refreshDueStatus(AthleteDue $due): void
    {
        $totalPaid = (int) $due->payments()->sum('paid_amount');
        $status = $totalPaid >= (int) $due->amount ? 'lunas' : 'belum_lunas';
        $due->update(['status' => $status]);
    }
}
