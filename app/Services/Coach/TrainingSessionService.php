<?php

namespace App\Services\Coach;

use App\Models\Coach;
use App\Models\TrainingSession;
use Illuminate\Support\Facades\DB;

class TrainingSessionService
{
    public function createForCoach(Coach $coach, array $data): TrainingSession
    {
        return DB::transaction(function () use ($coach, $data) {
            return TrainingSession::create([
                'coach_id' => $coach->id,
                'location_id' => $data['location_id'],
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'] ?? null,
                'title' => $data['title'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function update(TrainingSession $session, array $data): TrainingSession
    {
        return DB::transaction(function () use ($session, $data) {
            $session->update([
                'location_id' => $data['location_id'],
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'] ?? null,
                'title' => $data['title'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
            return $session;
        });
    }

    public function delete(TrainingSession $session): bool
    {
        if ($session->attendances()->exists()) {
            return false;
        }

        return DB::transaction(function () use ($session) {
            $session->delete();
            return true;
        });
    }
}
