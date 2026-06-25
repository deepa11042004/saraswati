<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Modules\AdminPanel\Services\StaffService;

class StaffController extends Controller
{
    public function __construct(private StaffService $staffService) {}

    public function index(Request $request)
    {
        $staff       = $this->staffService->list($request);
        $departments = $this->staffService->getActiveDepartments();
        return view('adminpanel::staff.index', compact('staff', 'departments'));
    }

    public function create()
    {
        $departments = $this->staffService->getActiveDepartments();
        return view('adminpanel::staff.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:staff,email',
            'phone'           => 'required|string|max:50',
            'position'        => 'required|string|max:255',
            'department_id'   => 'nullable|exists:departments,id',
            'hire_date'       => 'nullable|date',
            'salary'          => 'nullable|numeric|min:0',
            'employment_type' => 'required|in:Full-time,Part-time,Contract',
            'address'         => 'nullable|string',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $this->staffService->create($validated);
        return redirect()->route('admin.staff.index')->with('success', 'Staff member created successfully.');
    }

    public function show(Staff $staff)
    {
        $staff->load('department');
        return view('adminpanel::staff.show', compact('staff'));
    }

    public function edit(Staff $staff)
    {
        $departments = $this->staffService->getActiveDepartments();
        return view('adminpanel::staff.edit', compact('staff', 'departments'));
    }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => ['required', 'email', Rule::unique('staff')->ignore($staff->id)],
            'phone'           => 'required|string|max:50',
            'position'        => 'required|string|max:255',
            'department_id'   => 'nullable|exists:departments,id',
            'hire_date'       => 'nullable|date',
            'salary'          => 'nullable|numeric|min:0',
            'employment_type' => 'required|in:Full-time,Part-time,Contract',
            'address'         => 'nullable|string',
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $this->staffService->update($staff, $validated);
        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        $this->staffService->delete($staff);
        return redirect()->route('admin.staff.index')->with('success', 'Staff member deleted successfully.');
    }
}
