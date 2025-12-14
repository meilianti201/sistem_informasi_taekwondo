<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Coach;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AnnouncementsSeeder extends Seeder
{
    public function run(): void
    {
        $coaches = Coach::all();
        if ($coaches->isEmpty()) return;

        foreach ($coaches as $coach) {
            $announcement = Announcement::create([
                'coach_id' => $coach->id,
                'title' => 'Pengumuman Latihan dan Uji Kenaikan Tingkat',
                'content' => 'Latihan intensif pekan depan. Uji kenaikan tingkat direncanakan tanggal ' . Carbon::now()->addWeeks(2)->format('d-m-Y') . '.',
                'published_at' => Carbon::now()->subDays(rand(0, 3)),
            ]);

            $recipients = User::whereIn('role', ['pelatih', 'atlet', 'orang_tua'])->pluck('id')->all();
            $syncData = [];
            foreach ($recipients as $uid) {
                $syncData[$uid] = ['read_at' => rand(0, 1) ? Carbon::now()->subDays(rand(0, 2)) : null];
            }
            $announcement->recipients()->syncWithoutDetaching($syncData);
        }
    }
}
