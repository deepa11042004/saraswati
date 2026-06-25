<?php

namespace Modules\Doctor\Services;

use App\Models\Doctor;
use Illuminate\Support\Facades\Hash;

class DoctorProfileService
{
    public function getProfile(int $doctorId): Doctor
    {
        return Doctor::with('department')->findOrFail($doctorId);
    }

    public function updateProfile(int $doctorId, array $data): Doctor
    {
        $doctor = Doctor::findOrFail($doctorId);

        // Prevent changing sensitive fields from profile
        unset($data['department_id'], $data['is_active']);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if (isset($data['languages']) && is_string($data['languages'])) {
            $data['languages'] = array_map('trim', explode(',', $data['languages']));
        }

        if (isset($data['degrees']) && is_string($data['degrees'])) {
            $data['degrees'] = array_map('trim', explode(',', $data['degrees']));
        }

        $doctor->update($data);
        return $doctor->fresh('department');
    }
}
