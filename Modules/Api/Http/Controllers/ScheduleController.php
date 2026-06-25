<?php

namespace Modules\Api\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ScheduleController extends Controller
{
    /**
     * @OA\Get(
     *   path="/schedules",
     *   tags={"Schedules"},
     *   summary="List doctor schedules",
     *   @OA\Parameter(name="doctor_id", in="query", required=false, @OA\Schema(type="integer")),
     *   @OA\Parameter(name="day_of_week", in="query", required=false, @OA\Schema(type="string")),
     *   @OA\Response(response=200, description="Success")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Schedule::with(['doctor', 'department'])->where('is_active', true);

        if ($doctorId = $request->input('doctor_id')) {
            $query->where('doctor_id', $doctorId);
        }

        if ($day = $request->input('day_of_week')) {
            $query->where('day_of_week', $day);
        }

        $schedules = $query->orderBy('day_of_week')->get();
        return response()->json(['success' => true, 'data' => $schedules]);
    }
}
