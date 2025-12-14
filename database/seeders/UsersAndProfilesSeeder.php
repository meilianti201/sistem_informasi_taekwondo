<?php

namespace Database\Seeders;

use App\Models\Athlete;
use App\Models\Belt;
use App\Models\Coach;
use App\Models\ParentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UsersAndProfilesSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Admin utama
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Admin Klub', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        // Pelatih
        $coachesData = [
            ['name' => 'Budi Santoso', 'email' => 'pelatih1@gmail.com', 'phone' => '081234567890'],
            ['name' => 'Siti Rahma', 'email' => 'pelatih2@gmail.com', 'phone' => '081298765432'],
        ];

        $coaches = [];
        foreach ($coachesData as $c) {
            $user = User::updateOrCreate(
                ['email' => $c['email']],
                ['name' => $c['name'], 'password' => Hash::make('password'), 'role' => 'pelatih']
            );
            $coaches[] = Coach::updateOrCreate(['user_id' => $user->id], ['phone' => $c['phone']]);
        }

        // Orang tua
        $parentsData = [
            ['name' => 'Agus Pratama', 'email' => 'ortu1@gmail.com', 'phone' => '081200011122'],
            ['name' => 'Dewi Lestari', 'email' => 'ortu2@gmail.com', 'phone' => '081233344455'],
        ];

        $parents = [];
        foreach ($parentsData as $p) {
            $user = User::updateOrCreate(
                ['email' => $p['email']],
                ['name' => $p['name'], 'password' => Hash::make('password'), 'role' => 'orang_tua']
            );
            $parents[] = ParentProfile::updateOrCreate(['user_id' => $user->id], ['phone' => $p['phone']]);
        }

        // Atlet
        $beltPutih = Belt::where('name', 'Putih')->first();
        $beltKuning = Belt::where('name', 'Kuning')->first();
        $athletesData = [
            ['name' => 'Andi Saputra', 'email' => 'atlet1@gmail.com', 'gender' => 'L', 'is_active' => true, 'belt' => $beltPutih, 'coach' => $coaches[0]],
            ['name' => 'Bunga Citra', 'email' => 'atlet2@gmail.com', 'gender' => 'P', 'is_active' => true, 'belt' => $beltKuning, 'coach' => $coaches[1]],
            ['name' => 'Chandra Wijaya', 'email' => 'atlet3@gmail.com', 'gender' => 'L', 'is_active' => true, 'belt' => $beltPutih, 'coach' => $coaches[0]],
        ];

        $athletes = [];
        foreach ($athletesData as $a) {
            $user = User::updateOrCreate(
                ['email' => $a['email']],
                ['name' => $a['name'], 'password' => Hash::make('password'), 'role' => 'atlet']
            );
            $athletes[] = Athlete::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'gender' => $a['gender'],
                    'current_belt_id' => $a['belt']?->id,
                    'coach_id' => $a['coach']?->id,
                    'date_of_birth' => $faker->dateTimeBetween('-17 years', '-9 years')->format('Y-m-d'),
                ]
            );
        }

        // Hubungkan orang tua ke atlet
        if (isset($athletes[0])) {
            $athletes[0]->parents()->syncWithoutDetaching([
                $parents[0]->id => ['relation' => 'ayah'],
                $parents[1]->id => ['relation' => 'ibu'],
            ]);
        }

        if (isset($athletes[1])) {
            $athletes[1]->parents()->syncWithoutDetaching([
                $parents[1]->id => ['relation' => 'ibu'],
            ]);
        }
    }
}