<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(401);
        }

        $map = [
            'admin' => 'admin',
            'pelatih' => 'pelatih',
            'atlet' => 'atlet',
            'orang_tua' => 'orang_tua',
        ];

        $allowed = collect($roles)
            ->map(fn($r) => $map[$r] ?? $r)
            ->filter()
            ->values()
            ->all();

        if (!in_array($user->role, $allowed, true)) {
            abort(403);
        }

        return $next($request);
    }
}
