<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\DepartmentService;

class DepartmentController extends Controller
{
    public function __construct(private DepartmentService $departmentService) {}

    public function index(Request $request)
    {
        $departments = $this->departmentService->list($request);
        return view('adminpanel::departments.index', compact('departments'));
    }

    public function create()
    {
        return view('adminpanel::departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:departments,name',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $this->departmentService->create($validated);
        return redirect()->route('admin.departments.index')->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $department = $this->departmentService->findWithRelations($department->id);
        return view('adminpanel::departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        return view('adminpanel::departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:departments,name,' . $department->id,
            'description' => 'nullable|string',
            'icon'        => 'nullable|string',
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $this->departmentService->update($department, $validated);
        return redirect()->route('admin.departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $this->departmentService->delete($department);
        return redirect()->route('admin.departments.index')->with('success', 'Department deleted successfully.');
    }
}
