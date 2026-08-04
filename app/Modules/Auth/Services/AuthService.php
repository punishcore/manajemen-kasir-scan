<?php

namespace App\Modules\Auth\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Attempt to log in a user.
     *
     * @param array{username: string, password: string, remember?: bool} $credentials
     */
    public function login(array $credentials, string $ipAddress): User
    {
        $user = User::where('username', $credentials['username'])->first();

        // Generic error — do not reveal whether username or password is wrong
        $fail = fn () => throw ValidationException::withMessages([
            'username' => ['Kredensial tidak valid.'],
        ]);

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            $this->logAudit(null, 'login_failed', "Login gagal untuk username: {$credentials['username']}", $ipAddress);
            $fail();
        }

        if (! $user->is_active) {
            $this->logAudit($user->id, 'login_failed', 'Akun tidak aktif', $ipAddress);
            $fail();
        }

        Auth::login($user, $credentials['remember'] ?? false);

        $user->update(['last_login_at' => now()]);

        $this->logAudit($user->id, 'login_success', null, $ipAddress);

        return $user;
    }

    /**
     * Log out the current user.
     */
    public function logout(): void
    {
        $userId = Auth::id();
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        if ($userId) {
            $this->logAudit($userId, 'logout', null, request()->ip() ?? '');
        }
    }

    private function logAudit(?int $userId, string $action, ?string $description, string $ipAddress): void
    {
        AuditLog::create([
            'user_id'     => $userId,
            'action'      => $action,
            'description' => $description,
            'ip_address'  => $ipAddress,
            'created_at'  => now(),
        ]);
    }
}
