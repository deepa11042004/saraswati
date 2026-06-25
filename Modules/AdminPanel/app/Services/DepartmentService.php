<?php

namespace Modules\AdminPanel\Services;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class DepartmentService
{
    public function list(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Department::withCount(['doctors', 'appointments']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('name')->paginate($perPage)->withQueryString();
    }

    public function create(array $data): Department
    {
        return Department::create($data);
    }

    public function update(Department $department, array $data): Department
    {
        $department->update($data);
        return $department;
    }

    public function delete(Department $department): void
    {
        $department->delete();
    }

    public function findWithRelations(int $id): Department
    {
        return Department::with(['doctors', 'appointments'])->findOrFail($id);
    }
}
