<?php

namespace Modules\Doctor\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Doctor\Services\DoctorAppointmentService;

/**
 * @OA\Tag(name="Doctor Appointments", description="Doctor's own appointment management")
 */
class AppointmentController extends Controller
{
    public function __construct(private DoctorAppointmentService $appointmentService) {}

    /**
     * @OA\Get(
     *   path="/api/doctor/appointments",
     *   tags={"Doctor Appointments"},
     *   summary="Get doctor's appointments",
     *   security={{"sanctum":{}}},
     *   @OA\Response(response=200, description="Success")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $doctorId = $request->user()->id ?? session('doctor_id');
        $appointments = $this->appointmentService->getMyAppointments(
            $doctorId,
            $request->only(['status', 'date'])
        );

        return response()->json(['success' => true, 'data' => $appointments]);
    }

    /**
     * @OA\Get(
     *   path="/api/doctor/appointments/{id}",
     *   tags={"Doctor Appointments"},
     *   summary="Get single appointment",
     *   security={{"sanctum":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Success")
     * )
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $doctorId    = $request->user()->id ?? session('doctor_id');
        $appointment = $this->appointmentService->getAppointment($doctorId, $id);
        return response()->json(['success' => true, 'data' => $appointment]);
    }

    /**
     * @OA\Patch(
     *   path="/api/doctor/appointments/{id}/status",
     *   tags={"Doctor Appointments"},
     *   summary="Update appointment status",
     *   security={{"sanctum":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\RequestBody(required=true, @OA\JsonContent(
     *     @OA\Property(property="status", type="string", enum={"confirmed","cancelled","completed"})
     *   )),
     *   @OA\Response(response=200, description="Success")
     * )
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate(['status' => 'required|in:confirmed,cancelled,completed']);
        $doctorId    = $request->user()->id ?? session('doctor_id');
        $appointment = $this->appointmentService->updateStatus($doctorId, $id, $request->status);
        return response()->json(['success' => true, 'message' => 'Status updated', 'data' => $appointment]);
    }

    public function todaysAppointments(Request $request): JsonResponse
    {
        $doctorId = $request->user()->id ?? session('doctor_id');
        $appointments = $this->appointmentService->getTodaysAppointments($doctorId);
        return response()->json(['success' => true, 'data' => $appointments]);
    }

    public function stats(Request $request): JsonResponse
    {
        $doctorId = $request->user()->id ?? session('doctor_id');
        $stats    = $this->appointmentService->getStats($doctorId);
        return response()->json(['success' => true, 'data' => $stats]);
    }
}
