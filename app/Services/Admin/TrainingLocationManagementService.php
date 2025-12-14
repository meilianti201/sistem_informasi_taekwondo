<?php

namespace App\Services\Admin;

use App\Models\TrainingLocation;
use Illuminate\Support\Facades\DB;

class TrainingLocationManagementService
{
    public function create(array $data): TrainingLocation
    {
        return DB::transaction(function () use ($data) {
            return TrainingLocation::create([
                'name' => $data['name'],
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
            ]);
        });
    }

    public function update(TrainingLocation $location, array $data): TrainingLocation
    {
        return DB::transaction(function () use ($location, $data) {
            $location->update([
                'name' => $data['name'],
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
            ]);
            return $location;
        });
    }

    public function delete(TrainingLocation $location): bool
    {
        if ($location->sessions()->exists()) {
            return false;
        }

        return DB::transaction(function () use ($location) {
            $location->delete();
            return true;
        });
    }
}
