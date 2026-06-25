<?php

namespace Modules\Doctor\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Doctor\Services\DoctorAuthService;

class AuthController extends Controller
{
    public function __construct(private DoctorAuthService $authService) {}

    public function showLogin()
    {
        if ($this->authService->isAuthenticated()) {
            return redirect()->route('doctor.dashboard');
        }
        return view('doctor::auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($this->authService->attemptLogin(
            $request->email,
            $request->password,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();
            return redirect()->route('doctor.dashboard');
        }

        return back()->with('error', 'Invalid credentials or account is inactive.')->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);
        return redirect()->route('doctor.login');
    }
}
