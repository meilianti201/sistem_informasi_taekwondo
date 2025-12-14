<?php

namespace Database\Seeders;

use App\Models\Athlete;
use App\Models\AthleteDue;
use App\Models\MembershipFee;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class FinanceSeeder extends Seeder
{
    public function run(): void
    {
        MembershipFee::updateOrCreate(
            ['effective_from' => '2025-01-01'],
            ['amount' => 150000, 'effective_to' => '2025-06-30', 'notes' => 'Periode awal tahun 2025']
        );
        MembershipFee::updateOrCreate(
            ['effective_from' => '2025-07-01'],
            ['amount' => 175000, 'effective_to' => null, 'notes' => 'Penyesuaian biaya operasional']
        );

        $now = Carbon::now();
        $year = (int)$now->format('Y');
        $month = (int)$now->format('n');

        $activeFee = MembershipFee::where('effective_from', '<=', $now->toDateString())
            ->where(function ($q) use ($now) {
                $q->whereNull('effective_to')->orWhere('effective_to', '>=', $now->toDateString());
            })->orderBy('effective_from', 'desc')->first();

        $amount = $activeFee?->amount ?? 150000;
        $athletes = Athlete::all();
        foreach ($athletes as $athlete) {
            $due = AthleteDue::updateOrCreate(
                ['athlete_id' => $athlete->id, 'year' => $year, 'month' => $month],
                ['amount' => $amount, 'status' => 'belum_lunas']
            );

            if (rand(0, 1)) {
                Payment::create([
                    'athlete_due_id' => $due->id,
                    'paid_amount' => $amount,
                    'paid_at' => Carbon::now()->subDays(rand(0, 5)),
                    'method' => collect(['cash', 'transfer'])->random(),
                    'reference' => 'TRX' . rand(10000, 99999),
                    'recorded_by' => null,
                ]);
                $due->status = 'lunas';
                $due->save();
            }
        }
    }
}
