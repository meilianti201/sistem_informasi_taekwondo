<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Athlete;
use App\Models\Belt;
use App\Models\BeltProgression;
use App\Models\Coach;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Faker\Factory as Faker;
class ProgressAndAchievementsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $athletes = Athlete::with(['belt', 'coach'])->get();
        $belts = Belt::orderBy('level_order')->get();

        foreach ($athletes as $athlete) {
            $currentOrder = $athlete->belt?->level_order ?? 1;
            $nextBelt = $belts->firstWhere('level_order', $currentOrder + 1);
            if ($nextBelt) {
                BeltProgression::create([
                    'athlete_id' => $athlete->id,
                    'from_belt_id' => $athlete->belt?->id,
                    'to_belt_id' => $nextBelt->id,
                    'exam_date' => Carbon::now()->subMonths(1)->subDays(rand(0, 10))->format('Y-m-d'),
                    'approved_by' => $athlete->coach?->id,
                    'notes' => 'Lulus ujian kenaikan tingkat periode lalu.',
                ]);
            }

            // Prestasi contoh
            Achievement::create([
                'athlete_id' => $athlete->id,
                'event_name' => 'Kejuaraan Taekwondo Kota Ambon',
                'event_date' => Carbon::now()->subMonths(rand(2, 6))->format('Y-m-d'),
                'medal' => collect(['emas', 'perak', 'perunggu', 'partisipasi'])->random(),
                'category' => collect(['Pomsae Junior', 'Kyorugi Junior', 'Pomsae Cadet', 'Kyorugi Cadet'])->random(),
                'notes' => $faker->boolean(30) ? 'Pertandingan berjalan ketat, peningkatan signifikan.' : null,
            ]);
        }
    }
}
