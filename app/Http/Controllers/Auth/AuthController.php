<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\Auth\AuthServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(private readonly AuthServiceInterface $auth) {}

    /**
     * Tampilkan halaman login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        $remember = (bool) $request->boolean('remember');

        if ($this->auth->login($credentials['email'], $credentials['password'], $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            $default = match ($user?->role) {
                'admin' => route('admin.dashboard'),
                'pelatih' => route('coach.dashboard'),
                'atlet' => route('athlete.dashboard'),
                'orang_tua' => route('parent.dashboard'),
                default => route('login'),
            };

            if($user->role === 'atlet'){
                $athlete = $user->athlete;
                if ($athlete && !$athlete->is_active) {
                    $this->auth->logout();
                    return redirect()->route('login')
                        ->withErrors(['email' => 'Akun Anda belum diaktifkan oleh admin. Silakan hubungi admin.'])
                        ->onlyInput('email');
                }
            }

            return redirect()->intended($default);
        }

        return back()
            ->withErrors(['email' => 'Kredensial tidak valid. Periksa email atau kata sandi Anda.'])
            ->onlyInput('email');
    }

    /**
     * Logout
     */
    public function destroy(): RedirectResponse
    {
        $this->auth->logout();
        return redirect()->route('login')->with('status', 'Anda telah keluar.');
    }

    public function registerForm(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->auth->register($data);

        return redirect()->route('login')->with('status', 'Pendaftaran berhasil. Silakan Masuk.');
    }
}
