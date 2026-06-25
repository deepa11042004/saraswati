<?php

namespace Modules\Api\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AppointmentController extends Controller
{
    /**
     * @OA\Post(
     *   path="/appointments",
     *   tags={"Appointments"},
     *   summary="Book a new appointment",
     *   @OA\RequestBody(required=true, @OA\JsonContent(
     *     required={"patient_name","patient_email","patient_phone","patient_type","appointment_date"},
     *     @OA\Property(property="department_id", type="integer"),
     *     @OA\Property(property="doctor_id", type="integer"),
     *     @OA\Property(property="patient_name", type="string"),
     *     @OA\Property(property="patient_email", type="string", format="email"),
     *     @OA\Property(property="patient_phone", type="string"),
     *     @OA\Property(property="patient_type", type="string", enum={"New Patient","Returning Patient","Other"}),
     *     @OA\Property(property="appointment_date", type="string", format="date-time"),
     *     @OA\Property(property="message", type="string")
     *   )),
     *   @OA\Response(response=201, description="Appointment booked"),
     *   @OA\Response(response=422, description="Validation failed")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'department_id'    => 'nullable|exists:departments,id',
            'doctor_id'        => 'nullable|exists:doctors,id',
            'patient_name'     => 'required|string|max:255',
            'patient_email'    => 'required|email|max:255',
            'patient_phone'    => 'required|string|max:50',
            'patient_type'     => 'required|in:New Patient,Returning Patient,Other',
            'appointment_date' => 'required|date',
            'message'          => 'nullable|string',
        ]);

        $validated['status'] = 'pending';
        $appointment = Appointment::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Appointment booked successfully',
            'data'    => $appointment->load(['doctor', 'department']),
        ], 201);
    }

    /**
     * @OA\Get(
     *   path="/appointments/{id}",
     *   tags={"Appointments"},
     *   summary="Get appointment status",
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Success"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $appointment = Appointment::with(['doctor', 'department'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $appointment]);
    }
}
