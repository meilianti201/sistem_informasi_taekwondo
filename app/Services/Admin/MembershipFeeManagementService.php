<?php

namespace App\Services\Admin;

use App\Models\MembershipFee;
use App\Models\Athlete;
use App\Models\AthleteDue;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MembershipFeeManagementService
{
    protected function syncDuesForMonth(MembershipFee $fee, Carbon $month): void
    {
        $y = (int) $month->format('Y');
        $m = (int) $month->format('n');

        $fromDate = Carbon::parse($fee->effective_from)->startOfDay();
        $toDate = $fee->effective_to ? Carbon::parse($fee->effective_to)->endOfDay() : null;

        $monthStart = $month->copy()->startOfMonth();
        $monthEnd = $month->copy()->endOfMonth();

        $isActiveThisMonth = $fromDate->lte($monthEnd)
            && (is_null($toDate) || $toDate->gte($monthStart));

        if (! $isActiveThisMonth) {
            return;
        }

        $amount = (int) $fee->amount;
        $athletes = Athlete::query()->pluck('id');

        foreach ($athletes as $athleteId) {
            $due = AthleteDue::firstOrNew([
                'athlete_id' => $athleteId,
                'year' => $y,
                'month' => $m,
            ]);

            if ($due->exists) {
                if (empty($due->status)) {
                    $due->status = 'belum_lunas';
                    $due->save();
                }
                continue;
            }

            $due->amount = $amount;
            $due->status = $due->status ?? 'belum_lunas';
            $due->save();
        }
    }

    public function create(array $data): MembershipFee
    {
        return DB::transaction(function () use ($data) {
            $from = Carbon::parse($data['effective_from']);

            $openEnded = MembershipFee::whereNull('effective_to')
                ->where('effective_from', '<', $from->toDateString())
                ->orderByDesc('effective_from')
                ->first();
            if ($openEnded) {
                $openEnded->effective_to = $from->copy()->subDay();
                $openEnded->save();
            }


            return MembershipFee::create([
                'amount' => (int) $data['amount'],
                'effective_from' => $from->toDateString(),
                'effective_to' => $data['effective_to'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function update(MembershipFee $fee, array $data): MembershipFee
    {
        return DB::transaction(function () use ($fee, $data) {
            $from = Carbon::parse($data['effective_from']);
            $to = $data['effective_to'] ? Carbon::parse($data['effective_to']) : null;

            $fee->update([
                'amount' => (int) $data['amount'],
                'effective_from' => $from->toDateString(),
                'effective_to' => $to?->toDateString(),
                'notes' => $data['notes'] ?? null,
            ]);

            return $fee;
        });
    }

    public function syncCurrentMonthDuesForActiveFee(MembershipFee $fee): void
    {
        $now = Carbon::now();
        // Sinkronisasi bulan berjalan
        $this->syncDuesForMonth($fee, $now);
        // Sinkronisasi bulan berikutnya juga, agar periode yang akan datang langsung tampak di daftar admin
        $this->syncDuesForMonth($fee, $now->copy()->addMonthNoOverflow());
    }
}
