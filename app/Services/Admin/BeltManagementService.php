<?php

namespace App\Services\Admin;

use App\Models\Belt;
use Illuminate\Support\Facades\DB;

class BeltManagementService
{
    public function create(array $data): Belt
    {
        return DB::transaction(function () use ($data) {
            return Belt::create([
                'name' => $data['name'],
                'level_order' => $data['level_order'],
            ]);
        });
    }

    public function update(Belt $belt, array $data): Belt
    {
        return DB::transaction(function () use ($belt, $data) {
            $belt->update([
                'name' => $data['name'],
                'level_order' => $data['level_order'],
            ]);
            return $belt;
        });
    }

    public function delete(Belt $belt): bool
    {
        if ($belt->athletes()->exists()) {
            return false;
        }

        return DB::transaction(function () use ($belt) {
            $belt->delete();
            return true;
        });
    }
}
