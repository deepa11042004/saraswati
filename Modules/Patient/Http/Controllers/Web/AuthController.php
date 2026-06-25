<?php

namespace Modules\Patient\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Patient\Services\PatientAuthService;

class AuthController extends Controller
{
    public function __construct(private PatientAuthService $authService) {}

    public function showLogin()
    {
        if ($this->authService->isAuthenticated()) {
            return redirect()->route('patient.dashboard');
        }
        return view('patient::auth.login');
    }

    public function showRegister()
    {
        if ($this->authService->isAuthenticated()) {
            return redirect()->route('patient.dashboard');
        }
        return view('patient::auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:patients,email',
            'phone'    => 'required|string|max:50',
            'password' => 'required|string|min:8|confirmed',
            'gender'   => 'nullable|in:Male,Female,Other',
        ]);

        $validated['is_active'] = true;
        $this->authService->register($validated);

        return redirect()->route('patient.login')->with('success', 'Registration successful! Please login.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if ($this->authService->attemptLogin($request->email, $request->password)) {
            $request->session()->regenerate();
            return redirect()->route('patient.dashboard');
        }

        return back()->with('error', 'Invalid credentials or account is inactive.')->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);
        return redirect()->route('patient.login');
    }
}
