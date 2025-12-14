<?php

namespace App\Services\Coach;

use App\Models\Athlete;
use App\Models\Belt;
use App\Models\BeltProgression;
use App\Models\Coach;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BeltProgressionService
{
    public function createForCoach(Coach $coach, array $data): BeltProgression
    {
        $athlete = Athlete::with('belt')->findOrFail($data['athlete_id']);
        if ($athlete->coach_id !== $coach->id) {
            throw ValidationException::withMessages([
                'athlete_id' => 'Anda tidak berhak memperbarui kenaikan sabuk untuk atlet ini.',
            ]);
        }

        $toBelt = Belt::findOrFail($data['to_belt_id']);
        $fromBeltId = $athlete->current_belt_id;

        if ($fromBeltId) {
            $from = Belt::find($fromBeltId);
            if ($from && $from->level_order >= $toBelt->level_order) {
                throw ValidationException::withMessages([
                    'to_belt_id' => 'Tingkatan sabuk tujuan harus lebih tinggi dari sabuk saat ini.',
                ]);
            }
        }

        return DB::transaction(function () use ($athlete, $coach, $fromBeltId, $toBelt, $data) {
            $progress = BeltProgression::create([
                'athlete_id' => $athlete->id,
                'from_belt_id' => $fromBeltId,
                'to_belt_id' => $toBelt->id,
                'exam_date' => $data['exam_date'] ?? null,
                'approved_by' => $coach->id,
                'notes' => $data['notes'] ?? null,
            ]);

            $athlete->update(['current_belt_id' => $toBelt->id]);

            return $progress;
        });
    }

    public function updateForCoach(BeltProgression $progress, array $data): BeltProgression
    {
        $athlete = $progress->athlete()->first();
        $toBelt = Belt::findOrFail($data['to_belt_id']);

        $from = $progress->fromBelt()->first();
        if ($from && $from->level_order >= $toBelt->level_order) {
            throw ValidationException::withMessages([
                'to_belt_id' => 'Tingkatan sabuk tujuan harus lebih tinggi dari sabuk sebelumnya.',
            ]);
        }

        return DB::transaction(function () use ($progress, $athlete, $toBelt, $data) {
            $progress->update([
                'to_belt_id' => $toBelt->id,
                'exam_date' => $data['exam_date'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $latest = BeltProgression::where('athlete_id', $athlete->id)
                ->orderByDesc('exam_date')
                ->orderByDesc('id')
                ->first();
            if ($latest && $latest->id === $progress->id) {
                $athlete->update(['current_belt_id' => $toBelt->id]);
            }

            return $progress;
        });
    }
}
