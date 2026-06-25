<?php

namespace Modules\Api\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use OpenApi\Attributes as OA;

class DepartmentController extends Controller
{
    #[OA\Get(
        path: "/departments",
        summary: "List all active departments",
        tags: ["Departments"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean"),
                        new OA\Property(property: "data", type: "array", items: new OA\Items(type: "object"))
                    ]
                )
            )
        ]
    )]
    public function index(): JsonResponse
    {
        $departments = Department::where('is_active', true)
            ->withCount('doctors')
            ->orderBy('name')
            ->get();

        return response()->json(['success' => true, 'data' => $departments]);
    }

    #[OA\Get(
        path: "/departments/{id}",
        summary: "Get department details",
        tags: ["Departments"],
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
        $department = Department::with(['doctors' => function ($q) {
            $q->where('is_active', true)->orderBy('name');
        }])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $department]);
    }
}
