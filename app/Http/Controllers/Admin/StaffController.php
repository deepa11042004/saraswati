<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(Request $request)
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

        $staff = $query->orderBy('name')->paginate(15)->withQueryString();
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.staff.index', compact('staff', 'departments'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.staff.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'phone' => 'required|string|max:50',
            'position' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'employment_type' => 'required|in:Full-time,Part-time,Contract',
            'address' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');
        Staff::create($validated);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member created successfully.');
    }

    public function show(Staff $staff)
    {
        $staff->load('department');
        return view('admin.staff.show', compact('staff'));
    }

    public function edit(Staff $staff)
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.staff.edit', compact('staff', 'departments'));
    }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('staff')->ignore($staff->id)],
            'phone' => 'required|string|max:50',
            'position' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'employment_type' => 'required|in:Full-time,Part-time,Contract',
            'address' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $staff->update($validated);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff member deleted successfully.');
    }
}
