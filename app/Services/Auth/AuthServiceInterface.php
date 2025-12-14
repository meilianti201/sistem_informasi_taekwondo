<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;

interface AuthServiceInterface
{
    public function register(array $data): Authenticatable;
    
    public function login(string $email, string $password, bool $remember = false): bool;

    public function logout(): void;

    public function user(): ?Authenticatable;
}
