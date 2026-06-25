<?php

namespace Modules\Doctor\Services;

use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class DoctorAuthService
{
    /**
     * Attempt doctor login using email/password.
     */
    public function attemptLogin(string $email, string $password, bool $remember = false): bool
    {
        $doctor = Doctor::where('email', $email)->where('is_active', true)->first();

        if (!$doctor || !Hash::check($password, $doctor->password ?? '')) {
            return false;
        }

        // Store doctor in session
        session(['doctor_id' => $doctor->id, 'doctor_name' => $doctor->name]);
        return true;
    }

    public function logout(Request $request): void
    {
        $request->session()->forget(['doctor_id', 'doctor_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function getAuthenticatedDoctor(): ?Doctor
    {
        $doctorId = session('doctor_id');
        if (!$doctorId) return null;
        return Doctor::find($doctorId);
    }

    public function isAuthenticated(): bool
    {
        return session()->has('doctor_id') && session('doctor_id') !== null;
    }

    /**
     * API token-based login for mobile app.
     */
    public function loginAndGetToken(string $email, string $password): ?array
    {
        $doctor = Doctor::where('email', $email)->where('is_active', true)->first();

        if (!$doctor || !Hash::check($password, $doctor->password ?? '')) {
            return null;
        }

        // We use Sanctum tokens if available, otherwise return doctor data
        $token = method_exists($doctor, 'createToken')
            ? $doctor->createToken('doctor-mobile-token')->plainTextToken
            : null;

        return [
            'doctor' => $doctor->load('department'),
            'token'  => $token,
        ];
    }
}
