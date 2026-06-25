<?php

namespace Modules\AdminPanel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\AuthService;
use Illuminate\Support\Facades\Route;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function showLogin()
    {
        if ($this->authService->isAdminAuthenticated()) {
            return redirect()->route('admin.dashboard');
        }
        return view('adminpanel::auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($this->authService->attemptLogin($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->with('error', 'Invalid credentials or insufficient permissions.')->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);
        return redirect()->route('admin.login');
    }
}
