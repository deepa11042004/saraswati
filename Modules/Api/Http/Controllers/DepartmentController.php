<?php

namespace Modules\Api\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DepartmentController extends Controller
{
    /**
     * @OA\Get(
     *   path="/departments",
     *   tags={"Departments"},
     *   summary="List all active departments",
     *   @OA\Response(response=200, description="Success",
     *     @OA\JsonContent(@OA\Property(property="success",type="boolean"),@OA\Property(property="data",type="array",@OA\Items(type="object")))
     *   )
     * )
     */
    public function index(): JsonResponse
    {
        $departments = Department::where('is_active', true)
            ->withCount('doctors')
            ->orderBy('name')
            ->get();

        return response()->json(['success' => true, 'data' => $departments]);
    }

    /**
     * @OA\Get(
     *   path="/departments/{id}",
     *   tags={"Departments"},
     *   summary="Get department details",
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="Success"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $department = Department::with(['doctors' => function ($q) {
            $q->where('is_active', true)->orderBy('name');
        }])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $department]);
    }
}
