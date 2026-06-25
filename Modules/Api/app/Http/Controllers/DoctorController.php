<?php

namespace Modules\Api\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use OpenApi\Attributes as OA;

class DoctorController extends Controller
{
#[OA\Get(
        path: "/doctors",
        summary: "List all active doctors with full details",
        tags: ["Doctors"],
        parameters: [
            new OA\Parameter(name: "department_id", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "search", in: "query", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Success")
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $query = Doctor::with(['department', 'schedules' => function ($q) {
            $q->where('is_active', true)->orderBy('day_of_week');
        }])->where('is_active', true);

        if ($deptId = $request->input('department_id')) {
            $query->where('department_id', $deptId);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%");
            });
        }

        $doctors = $query->orderBy('name')->get();
        return response()->json(['success' => true, 'data' => $doctors]);
    }

    #[OA\Get(
        path: "/doctors/{id}",
        summary: "Get doctor detail with schedules",
        tags: ["Doctors"],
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
        $doctor = Doctor::with(['department', 'schedules' => function ($q) {
            $q->where('is_active', true)->orderBy('day_of_week');
        }])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $doctor]);
    }

    #[OA\Get(
        path: "/doctors/{id}/availability",
        summary: "Get doctor weekly availability",
        tags: ["Doctors"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Not found")
        ]
    )]
    public function getAvailability(int $id): JsonResponse
    {
        $doctor = Doctor::findOrFail($id);
        $schedules = $doctor->schedules()
            ->where('is_active', true)
            ->get(['day_of_week', 'start_time', 'end_time']);

        return response()->json([
            'success' => true,
            'data' => $schedules
        ]);
    }

    #[OA\Get(
        path: "/doctors/{id}/slots",
        summary: "Get available doctor slots for a specific date",
        tags: ["Doctors"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "date", in: "query", required: true, schema: new OA\Schema(type: "string", format: "date"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Not found")
        ]
    )]
    public function getSlots(int $id, Request $request): JsonResponse
    {
        $date = $request->get('date');
        if (!$date) {
            return response()->json(['success' => false, 'message' => 'Date is required'], 400);
        }

        // Fetch slots from the doctor_slots table
        $query = \App\Models\DoctorSlot::where('doctor_id', $id)
            ->whereDate('slot_datetime', $date);

        // If today, only show future slots
        if ($date == date('Y-m-d')) {
            $query->where('slot_datetime', '>', now());
        }

        $slots = $query->orderBy('slot_datetime')->get();

        $formattedSlots = $slots->map(function($slot) {
            return [
                'id' => $slot->id,
                'time' => $slot->slot_datetime->format('H:i'),
                'available' => $slot->status === 'free'
            ];
        });

        return response()->json(['success' => true, 'data' => $formattedSlots]);
    }

    #[OA\Get(
        path: "/doctors/{id}/dates",
        summary: "Get available doctor appointment dates",
        tags: ["Doctors"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Success"),
            new OA\Response(response: 404, description: "Not found")
        ]
    )]
    public function getDates(int $id): JsonResponse
    {
        $dates = \App\Models\DoctorSlot::where('doctor_id', $id)
            ->where('slot_datetime', '>=', date('Y-m-d'))
            ->where('status', 'free')
            ->distinct()
            ->get([\Illuminate\Support\Facades\DB::raw('DATE(slot_datetime) as date')])
            ->pluck('date');

        return response()->json(['success' => true, 'data' => $dates]);
    }
}
