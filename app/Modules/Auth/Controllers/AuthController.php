<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Requests\LoginRequest;
use App\Modules\Auth\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function showLogin(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        // Rate limit: max 5 per minute per IP+username combo
        $key = 'login:' . $request->ip() . '|' . $request->input('username');

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'username' => ["Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik."],
            ]);
        }

        try {
            $user = $this->authService->login(
                $request->validated(),
                $request->ip() ?? '',
            );

            RateLimiter::clear($key);
            $request->session()->regenerate();

            return redirect()->intended(
                $user->isAdmin() ? route('dashboard') : route('kasir.index'),
            );
        } catch (ValidationException $e) {
            RateLimiter::hit($key, 60);
            throw $e;
        }
    }

    public function logout(): RedirectResponse
    {
        $this->authService->logout();

        return redirect()->route('login');
    }
}
