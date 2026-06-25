<?php

namespace Modules\Patient\Services;

use App\Models\Patient;
use Illuminate\Support\Facades\Hash;

class PatientProfileService
{
    public function getProfile(int $patientId): Patient
    {
        return Patient::findOrFail($patientId);
    }

    public function updateProfile(int $patientId, array $data): Patient
    {
        $patient = Patient::findOrFail($patientId);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $patient->update($data);
        return $patient->fresh();
    }
}
