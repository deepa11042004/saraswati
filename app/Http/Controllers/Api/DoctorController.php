<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Doctor::with('department');

        // Filter by department if provided
        if ($request->has('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Filter active doctors
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $doctors = $query->where('is_active', true)->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $doctors
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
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
            'languages' => 'nullable|array',
            'degrees' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $doctor = Doctor::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Doctor created successfully',
            'data' => $doctor->load('department')
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $doctor = Doctor::with(['department', 'schedules', 'appointments'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $doctor
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $doctor = Doctor::findOrFail($id);

        $validated = $request->validate([
            'name' => 'string|max:255',
            'title' => 'nullable|string|max:255',
            'specialization' => 'string|max:255',
            'department_id' => 'exists:departments,id',
            'bio' => 'nullable|string',
            'email' => 'email|max:255',
            'phone' => 'string|max:50',
            'photo' => 'nullable|string',
            'work_days' => 'nullable|array',
            'languages' => 'nullable|array',
            'degrees' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $doctor->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Doctor updated successfully',
            'data' => $doctor->load('department')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Doctor deleted successfully'
        ]);
    }
}
