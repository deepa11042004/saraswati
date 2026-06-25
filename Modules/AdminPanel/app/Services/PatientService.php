<?php

namespace Modules\AdminPanel\Services;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PatientService
{
    public function list(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Patient::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
    }

    public function create(array $data): Patient
    {
        return Patient::create($data);
    }

    public function update(Patient $patient, array $data): Patient
    {
        $patient->update($data);
        return $patient;
    }

    public function delete(Patient $patient): void
    {
        $patient->delete();
    }

    public function findWithRelations(Patient $patient): Patient
    {
        return $patient->load(['billings' => function ($q) {
            $q->orderBy('created_at', 'desc')->take(10);
        }]);
    }
}
