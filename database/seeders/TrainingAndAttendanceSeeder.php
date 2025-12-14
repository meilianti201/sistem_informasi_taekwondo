<?php

namespace Database\Seeders;

use App\Models\Athlete;
use App\Models\Coach;
use App\Models\TrainingLocation;
use App\Models\TrainingSession;
use App\Models\Attendance;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Faker\Factory as Faker;

class TrainingAndAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $coaches = Coach::all();
        $locations = TrainingLocation::all();
        if ($coaches->isEmpty() || $locations->isEmpty()) return;

        foreach ($coaches as $coach) {
            for ($i = 0; $i < 3; $i++) {
                $start = Carbon::now()->subDays(7 - ($i * 2))->setTime(16, 0);
                $end = (clone $start)->addHours(2);
                
                $session = TrainingSession::create([
                    'coach_id' => $coach->id,
                    'location_id' => $locations->random()->id,
                    'start_at' => $start,
                    'end_at' => $end,
                    'title' => 'Latihan rutin ' . ($i + 1),
                    'notes' => 'Fokus pada poomsae dan sparring ringan',
                ]);

                $athletes = Athlete::where('coach_id', $coach->id)->get();
                foreach ($athletes as $athlete) {
                    Attendance::create([
                        'training_session_id' => $session->id,
                        'athlete_id' => $athlete->id,
                        'status' => collect(['hadir', 'izin', 'sakit', 'absen'])->random(),
                        'remarks' => $faker->boolean(20) ? 'Catatan pelatih: perhatikan kuda-kuda.' : null,
                    ]);
                }
            }
        }
    }
}