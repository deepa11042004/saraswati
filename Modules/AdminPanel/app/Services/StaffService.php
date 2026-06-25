<?php

namespace Modules\AdminPanel\Services;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class StaffService
{
    public function list(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Staff::with('department');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($dept = $request->input('department_id')) {
            $query->where('department_id', $dept);
        }

        return $query->orderBy('name')->paginate($perPage)->withQueryString();
    }

    public function getActiveDepartments(): Collection
    {
        return Department::where('is_active', true)->orderBy('name')->get();
    }

    public function create(array $data): Staff
    {
        return Staff::create($data);
    }

    public function update(Staff $staff, array $data): Staff
    {
        $staff->update($data);
        return $staff;
    }

    public function delete(Staff $staff): void
    {
        $staff->delete();
    }
}
