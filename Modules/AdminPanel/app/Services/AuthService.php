<?php

namespace Modules\AdminPanel\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function attemptLogin(array $credentials, bool $remember = false): bool
    {
        if (!Auth::attempt($credentials, $remember)) {
            return false;
        }

        if (!Auth::user()->isAdmin()) {
            Auth::logout();
            return false;
        }

        return true;
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function isAdminAuthenticated(): bool
    {
        return Auth::check() && Auth::user()->isAdmin();
    }
}
