<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Modules\AdminPanel\Services\DoctorService;

class DoctorController extends Controller
{
    public function __construct(private DoctorService $doctorService) {}

    public function index(Request $request)
    {
        $doctors     = $this->doctorService->list($request);
        $departments = $this->doctorService->getActiveDepartments();
        return view('adminpanel::doctors.index', compact('doctors', 'departments'));
    }

    public function create()
    {
        $departments = $this->doctorService->getActiveDepartments();
        return view('adminpanel::doctors.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'title'          => 'nullable|string|max:255',
            'specialization' => 'required|string|max:255',
            'department_id'  => 'required|exists:departments,id',
            'bio'            => 'nullable|string',
            'email'          => 'required|email|max:255',
            'phone'          => 'required|string|max:50',
            'photo'          => 'nullable|image|max:2048',
            'certificates'   => 'nullable|array',
            'certificates.*' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
            'work_days'      => 'nullable|array',
            'languages'      => 'nullable|string',
            'degrees'        => 'nullable|string',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $this->doctorService->create($validated);
        return redirect()->route('admin.doctors.index')->with('success', 'Doctor created successfully.');
    }

    public function show(Doctor $doctor)
    {
        $doctor = $this->doctorService->findWithRelations($doctor->id);
        return view('adminpanel::doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $departments = $this->doctorService->getActiveDepartments();
        return view('adminpanel::doctors.edit', compact('doctor', 'departments'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'title'          => 'nullable|string|max:255',
            'specialization' => 'required|string|max:255',
            'department_id'  => 'required|exists:departments,id',
            'bio'            => 'nullable|string',
            'email'          => 'required|email|max:255',
            'phone'          => 'required|string|max:50',
            'photo'          => 'nullable|image|max:2048',
            'certificates'   => 'nullable|array',
            'certificates.*' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
            'work_days'      => 'nullable|array',
            'languages'      => 'nullable|string',
            'degrees'        => 'nullable|string',
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $this->doctorService->update($doctor, $validated);
        return redirect()->route('admin.doctors.index')->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        $this->doctorService->delete($doctor);
        return redirect()->route('admin.doctors.index')->with('success', 'Doctor deleted successfully.');
    }

    public function slots(Request $request, Doctor $doctor)
    {
        $slots = $this->doctorService->getSlots($doctor, $request);
        return view('adminpanel::doctors.slots', compact('doctor', 'slots'));
    }
}
