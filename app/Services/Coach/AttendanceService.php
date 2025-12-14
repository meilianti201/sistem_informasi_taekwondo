<?php

namespace App\Services\Coach;

use App\Models\Attendance;
use App\Models\Coach;
use App\Models\TrainingSession;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    public function upsertForSession(TrainingSession $session, Coach $coach, array $records): void
    {
        $allowedAthleteIds = $coach->athletes()->pluck('id')->all();

        DB::transaction(function () use ($session, $records, $allowedAthleteIds) {
            foreach ($records as $rec) {
                $athleteId = (int) ($rec['athlete_id'] ?? 0);
                if (!in_array($athleteId, $allowedAthleteIds, true)) {
                    continue;
                }
                Attendance::updateOrCreate(
                    [
                        'training_session_id' => $session->id,
                        'athlete_id' => $athleteId,
                    ],
                    [
                        'status' => $rec['status'],
                        'remarks' => $rec['remarks'] ?? null,
                    ]
                );
            }
        });
    }
}
