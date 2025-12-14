<?php

namespace App\Services\Admin;

use App\Models\{User, Athlete, Coach, ParentProfile};
use Illuminate\Support\Facades\DB;

class UserManagementService
{
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'password' => $data['password'],
            ]);

            $this->syncRoleProfile($user, $data['role']);

            return $user;
        });
    }

    public function update(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $payload = [
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
            ];
            if (!empty($data['password'])) {
                $payload['password'] = $data['password'];
            }
            $user->update($payload);

            $this->syncRoleProfile($user, $data['role']);

            return $user;
        });
    }

    public function delete(User $user): void
    {
        DB::transaction(function () use ($user) {
            match ($user->role) {
                'pelatih' => $user->coach()?->delete(),
                'atlet' => $user->athlete()?->delete(),
                'orang_tua' => $user->parentProfile()?->delete(),
                default => null,
            };
            $user->delete();
        });
    }

    protected function syncRoleProfile(User $user, string $role): void
    {
        if ($user->wasChanged('role')) {
            $user->coach()?->delete();
            $user->athlete()?->delete();
            $user->parentProfile()?->delete();
        }

        match ($role) {
            'pelatih' => Coach::firstOrCreate(['user_id' => $user->id]),
            'atlet' => Athlete::firstOrCreate(['user_id' => $user->id]),
            'orang_tua' => ParentProfile::firstOrCreate(['user_id' => $user->id]),
            default => null,
        };
    }

    public function toggleStatus(User $user): void
    {
        if ($user->role === 'atlet' && $user->athlete) {
            $user->athlete->update([
                'is_active' => !$user->athlete->is_active,
            ]);
        }
    }
}
