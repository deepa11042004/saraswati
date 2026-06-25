<?php

namespace Modules\Api\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use OpenApi\Attributes as OA;

class AppointmentController extends Controller
{
    private \Modules\Core\Services\GlobalAppointmentService $appointmentService;

    public function __construct(\Modules\Core\Services\GlobalAppointmentService $appointmentService)
    {
        $this->appointmentService = $appointmentService;
    }

    #[OA\Post(
        path: "/appointments",
        summary: "Book a new appointment with slot_id",
        tags: ["Appointments"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["slot_id", "name", "email", "phone"],
                properties: [
                    new OA\Property(property: "slot_id", type: "integer", description: "The ID of the time slot from /api/doctors/{id}/slots"),
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "email", type: "string", format: "email"),
                    new OA\Property(property: "phone", type: "string"),
                    new OA\Property(property: "patient_type", type: "string", enum: ["New Patient", "Returning Patient"]),
                    new OA\Property(property: "message", type: "string")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Appointment booked"),
            new OA\Response(response: 422, description: "Validation failed or slot taken")
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'slot_id'      => 'required|exists:doctor_slots,id',
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'phone'        => 'required|string|max:50',
            'patient_type' => 'nullable|string|in:New Patient,Returning Patient',
            'message'      => 'nullable|string',
        ]);

        try {
            // Fetch slot details
            $slot = \App\Models\DoctorSlot::findOrFail($validated['slot_id']);
            
            if ($slot->status !== 'free') {
                throw new \Exception("This slot is no longer available.");
            }

            // Prepare data for service
            $data = [
                'doctor_id'        => $slot->doctor_id,
                'department_id'    => $slot->doctor->department_id,
                'appointment_date' => $slot->slot_datetime->format('Y-m-d'),
                'appointment_time' => $slot->slot_datetime->format('H:i'),
                'name'             => $validated['name'],
                'email'            => $validated['email'],
                'phone'            => $validated['phone'],
                'patient'          => $validated['patient_type'] ?? 'New Patient',
                'message'          => $validated['message'] ?? null,
            ];
            
            $appointment = $this->appointmentService->bookAppointment($data);

            return response()->json([
                'success' => true,
                'message' => 'Appointment booked successfully',
                'data'    => $appointment->load(['doctor', 'department']),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    #[OA\Get(
        path: "/appointments/{id}",
        summary: "Get appointment status",
        tags: ["Appointments"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Not found")
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $appointment = Appointment::with(['doctor', 'department'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $appointment]);
    }

    #[OA\Patch(
        path: "/appointments/{id}/cancel",
        summary: "Cancel an appointment",
        description: "Cancels the authenticated user's appointment and frees the booked slot. Requires a bearer token; the appointment's phone must match the logged-in user.",
        tags: ["Appointments"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Appointment cancelled",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "message", type: "string", example: "Appointment cancelled successfully"),
                        new OA\Property(property: "data", type: "object"),
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated"),
            new OA\Response(response: 403, description: "Not your appointment"),
            new OA\Response(response: 404, description: "Appointment not found"),
            new OA\Response(response: 422, description: "Already cancelled/completed"),
        ]
    )]
    public function cancel(Request $request, int $id): JsonResponse
    {
        $appointment = Appointment::findOrFail($id);

        if (! $this->ownsAppointment($request->user(), $appointment)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to modify this appointment.',
            ], 403);
        }

        try {
            $appointment = $this->appointmentService->cancelAppointment($appointment);

            return response()->json([
                'success' => true,
                'message' => 'Appointment cancelled successfully',
                'data'    => $appointment,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    #[OA\Patch(
        path: "/appointments/{id}/reschedule",
        summary: "Reschedule an appointment to a new slot",
        description: "Moves the authenticated user's appointment to a different free slot. Frees the old slot and books the new one. Requires a bearer token; the appointment's phone must match the logged-in user. Get valid slot_id values from /api/doctors/{id}/slots or /api/slots.",
        tags: ["Appointments"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["slot_id"],
                properties: [
                    new OA\Property(property: "slot_id", type: "integer", description: "ID of the new free slot from /api/doctors/{id}/slots"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Appointment rescheduled",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "message", type: "string", example: "Appointment rescheduled successfully"),
                        new OA\Property(property: "data", type: "object"),
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated"),
            new OA\Response(response: 403, description: "Not your appointment"),
            new OA\Response(response: 404, description: "Appointment not found"),
            new OA\Response(response: 422, description: "Slot taken / in the past / appointment not modifiable"),
        ]
    )]
    public function reschedule(Request $request, int $id): JsonResponse
    {
        $appointment = Appointment::findOrFail($id);

        if (! $this->ownsAppointment($request->user(), $appointment)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to modify this appointment.',
            ], 403);
        }

        $validated = $request->validate([
            'slot_id' => 'required|exists:doctor_slots,id',
        ]);

        try {
            $appointment = $this->appointmentService->rescheduleAppointment($appointment, (int) $validated['slot_id']);

            return response()->json([
                'success' => true,
                'message' => 'Appointment rescheduled successfully',
                'data'    => $appointment,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Ownership check: the logged-in user's phone must match the appointment's
     * phone (compared on the last 10 digits, format-tolerant).
     */
    private function ownsAppointment($user, Appointment $appointment): bool
    {
        if (! $user) {
            return false;
        }

        $userPhone = substr(preg_replace('/\D+/', '', (string) $user->phone), -10);
        $apptPhone = substr(preg_replace('/\D+/', '', (string) $appointment->patient_phone), -10);

        return $userPhone !== '' && $userPhone === $apptPhone;
    }
}
