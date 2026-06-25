<?php

namespace Modules\Api\Http\Controllers;

use App\Models\DoctorSlot;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Core\Services\SlotGenerationService;
use OpenApi\Attributes as OA;

class DoctorSlotController extends Controller
{
    #[OA\Get(
        path: "/slots",
        summary: "List doctor slots",
        tags: ["Doctor Slots"],
        parameters: [
            new OA\Parameter(name: "doctor_id", in: "query", required: false, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "date", in: "query", required: false, schema: new OA\Schema(type: "string", format: "date"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Success")
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $query = DoctorSlot::with(['doctor', 'schedule'])->where('status', 'free');

        if ($doctorId = $request->query('doctor_id')) {
            $query->where('doctor_id', $doctorId);
        }

        if ($date = $request->query('date')) {
            $query->whereDate('slot_datetime', $date);
        }

        $slots = $query->orderBy('slot_datetime')->get();

        return response()->json(['success' => true, 'data' => $slots]);
    }

    #[OA\Post(
        path: "/slots/refresh",
        summary: "Refresh/generate doctor slots from schedules for the next 14 days",
        tags: ["Doctor Slots"],
        responses: [
            new OA\Response(response: 200, description: "Slots refreshed successfully"),
            new OA\Response(response: 500, description: "Error")
        ]
    )]
    public function refresh(SlotGenerationService $slotService): JsonResponse
    {
        $slotService->refreshAll();

        return response()->json([
            'success' => true,
            'message' => 'Doctor slots refreshed for active schedules',
        ]);
    }
}
