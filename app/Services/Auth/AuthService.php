<?php

namespace App\Services\Auth;

use App\Models\Athlete;
use App\Models\User;
use Illuminate\Auth\AuthManager;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\DB;

class AuthService implements AuthServiceInterface
{
    protected StatefulGuard $guard;

    public function __construct(AuthManager $auth)
    {
        $this->guard = $auth->guard();
    }

    public function login(string $email, string $password, bool $remember = false): bool
    {
        $ok = $this->guard->attempt(
            ['email' => $email, 'password' => $password],
            $remember
        );

        if ($ok) {
            session()->regenerate();
        }

        return $ok;
    }

    public function logout(): void
    {
        $this->guard->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    public function user(): ?Authenticatable
    {
        return $this->guard->user();
    }

    public function register(array $data): Authenticatable
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'atlet',
            ]);

            Athlete::create([
                'user_id' => $user->id,
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
            ]);

            return $user;
        });
    }
}
