<?php

namespace Modules\Api\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DoctorController extends Controller
{
    /**
     * @OA\Get(
     *   path="/doctors",
     *   tags={"Doctors"},
     *   summary="List all active doctors",
     *   @OA\Parameter(name="department_id", in="query", required=false, @OA\Schema(type="integer")),
     *   @OA\Parameter(name="search", in="query", required=false, @OA\Schema(type="string")),
     *   @OA\Response(response=200, description="Success")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Doctor::with('department')->where('is_active', true);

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

    /**
     * @OA\Get(
     *   path="/doctors/{id}",
     *   tags={"Doctors"},
     *   summary="Get doctor detail with schedules",
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Success"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $doctor = Doctor::with(['department', 'schedules' => function ($q) {
            $q->where('is_active', true)->orderBy('day_of_week');
        }])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $doctor]);
    }
}
