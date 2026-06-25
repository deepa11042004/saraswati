<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('department');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        if ($dept = $request->input('department_id')) {
            $query->where('department_id', $dept);
        }

        $doctors = $query->orderBy('name')->paginate(15)->withQueryString();
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.doctors.index', compact('doctors', 'departments'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.doctors.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'specialization' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'bio' => 'nullable|string',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'photo' => 'nullable|string',
            'work_days' => 'nullable|array',
            'languages' => 'nullable|string',
            'degrees' => 'nullable|string',
        ]);

        $validated['languages'] = $validated['languages'] ? array_map('trim', explode(',', $validated['languages'])) : null;
        $validated['degrees'] = $validated['degrees'] ? array_map('trim', explode(',', $validated['degrees'])) : null;
        $validated['is_active'] = $request->has('is_active');

        Doctor::create($validated);

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor created successfully.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['department', 'schedules', 'appointments' => function ($q) {
            $q->orderBy('appointment_date', 'desc')->take(10);
        }]);
        return view('admin.doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.doctors.edit', compact('doctor', 'departments'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'specialization' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'bio' => 'nullable|string',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'photo' => 'nullable|string',
            'work_days' => 'nullable|array',
            'languages' => 'nullable|string',
            'degrees' => 'nullable|string',
        ]);

        $validated['languages'] = $validated['languages'] ? array_map('trim', explode(',', $validated['languages'])) : null;
        $validated['degrees'] = $validated['degrees'] ? array_map('trim', explode(',', $validated['degrees'])) : null;
        $validated['is_active'] = $request->has('is_active');

        $doctor->update($validated);

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('admin.doctors.index')->with('success', 'Doctor deleted successfully.');
    }
}
