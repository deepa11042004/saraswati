<?php

namespace Modules\Patient\Services;

use App\Models\Patient;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class PatientAuthService
{
    public function register(array $data): Patient
    {
        $data['password'] = Hash::make($data['password']);
        return Patient::create($data);
    }

    public function attemptLogin(string $email, string $password): bool
    {
        $patient = Patient::where('email', $email)->where('is_active', true)->first();

        if (!$patient || !Hash::check($password, $patient->password ?? '')) {
            return false;
        }

        session(['patient_id' => $patient->id, 'patient_name' => $patient->name]);
        return true;
    }

    public function logout(Request $request): void
    {
        $request->session()->forget(['patient_id', 'patient_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function getAuthenticatedPatient(): ?Patient
    {
        $id = session('patient_id');
        if (!$id) return null;
        return Patient::find($id);
    }

    public function isAuthenticated(): bool
    {
        return session()->has('patient_id') && session('patient_id') !== null;
    }

    public function loginAndGetToken(string $email, string $password): ?array
    {
        $patient = Patient::where('email', $email)->where('is_active', true)->first();

        if (!$patient || !Hash::check($password, $patient->password ?? '')) {
            return null;
        }

        $token = method_exists($patient, 'createToken')
            ? $patient->createToken('patient-mobile-token')->plainTextToken
            : null;

        return [
            'patient' => $patient,
            'token'   => $token,
        ];
    }
}
