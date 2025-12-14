<?php

namespace Database\Seeders;

use App\Models\Belt;
use App\Models\TrainingLocation;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $belts = [
            ['name' => 'Putih', 'level_order' => 1],
            ['name' => 'Kuning', 'level_order' => 2],
            ['name' => 'Kuning Strip Hijau', 'level_order' => 3],
            ['name' => 'Hijau', 'level_order' => 4],
            ['name' => 'Hijau Strip Biru', 'level_order' => 5],
            ['name' => 'Biru', 'level_order' => 6],
            ['name' => 'Biru Strip Merah', 'level_order' => 7],
            ['name' => 'Merah', 'level_order' => 8],
            ['name' => 'Merah Strip Hitam', 'level_order' => 9],
            ['name' => 'Hitam', 'level_order' => 10],
        ];

        foreach ($belts as $belt) {
            Belt::updateOrCreate(['name' => $belt['name']], $belt);
        }

        $locations = [
            ['name' => 'Dojo Utama - Pontianak', 'address' => 'Jl. AY Patty No.10', 'city' => 'Pontianak'],
            ['name' => 'Gor Serbaguna - Pontianak', 'address' => 'Jl. Kudamati Raya', 'city' => 'Pontianak'],
            ['name' => 'Lapangan Indoor - Pontianak', 'address' => 'Jl. Wolter Monginsidi', 'city' => 'Pontianak'],
        ];

        foreach ($locations as $loc) {
            TrainingLocation::updateOrCreate(['name' => $loc['name']], $loc);
        }
    }
}
