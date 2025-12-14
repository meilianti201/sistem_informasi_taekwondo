<?php

namespace App\Services\Coach;

use App\Models\Achievement;
use App\Models\Athlete;
use App\Models\Coach;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AchievementService
{
    public function createForCoach(Coach $coach, array $data): Achievement
    {
        $athlete = Athlete::findOrFail($data['athlete_id']);
        if ($athlete->coach_id !== $coach->id) {
            throw ValidationException::withMessages([
                'athlete_id' => 'Anda tidak berhak menambahkan prestasi untuk atlet ini.',
            ]);
        }

        return DB::transaction(function () use ($data, $athlete) {
            return Achievement::create([
                'athlete_id' => $athlete->id,
                'event_name' => $data['event_name'],
                'event_date' => $data['event_date'],
                'medal' => $data['medal'] ?? null,
                'category' => $data['category'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function update(Achievement $achievement, array $data): Achievement
    {
        return DB::transaction(function () use ($achievement, $data) {
            $achievement->update([
                'event_name' => $data['event_name'],
                'event_date' => $data['event_date'],
                'medal' => $data['medal'] ?? null,
                'category' => $data['category'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
            return $achievement;
        });
    }
}
