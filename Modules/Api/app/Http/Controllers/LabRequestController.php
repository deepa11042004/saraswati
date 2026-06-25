<?php

namespace Modules\Api\Http\Controllers;

use App\Models\LabPackage;
use App\Models\LabRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use OpenApi\Attributes as OA;

class LabRequestController extends Controller
{
    /**
     * @OA\Post(
     *   path="/lab-requests",
     *   tags={"Lab Requests"},
     *   summary="Create a new lab test request",
     *   @OA\RequestBody(required=true, @OA\JsonContent(
     *     required={"name","email","phone"},
     *     @OA\Property(property="name", type="string", example="John Doe"),
     *     @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *     @OA\Property(property="phone", type="string", example="1234567890"),
     *     @OA\Property(property="package", type="string", description="Optional package ID or name", example="Full Body Check"),
     *     @OA\Property(property="tests", type="array", description="Optional list of selected tests", @OA\Items(type="string"), example={"CBC","LFT","KFT"}),
     *     @OA\Property(property="notes", type="string", description="Optional additional notes", example="Please do fasting sample."),
     *     @OA\Property(property="prescription_image", type="string", format="binary", description="Optional prescription file upload")
     *   )),
     *   @OA\Response(response=201, description="Lab request created"),
     *   @OA\Response(response=422, description="Validation failed")
     * )
     */
    #[OA\Post(
        path: "/lab-requests",
        summary: "Create a new lab test request",
        tags: ["Lab Requests"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name", "email", "phone"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "John Doe"),
                    new OA\Property(property: "email", type: "string", format: "email", example: "john@example.com"),
                    new OA\Property(property: "phone", type: "string", example: "1234567890"),
                    new OA\Property(property: "package", type: "string", example: "Full Body Check"),
                    new OA\Property(property: "tests", type: "array", items: new OA\Items(type: "string"), example: ["CBC", "LFT"]),
                    new OA\Property(property: "notes", type: "string", example: "Please do fasting sample."),
                    new OA\Property(property: "prescription_image", type: "string", format: "binary")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Lab request created"),
            new OA\Response(response: 422, description: "Validation failed")
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'tests' => 'nullable|array',
            'tests.*' => 'string|max:255',
            'package' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'prescription_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($request->hasFile('prescription_image')) {
            $validated['prescription_path'] = $request->file('prescription_image')->store('lab-prescriptions', 'public');
        }

        $labRequest = LabRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'tests' => $validated['tests'] ?? [],
            'package' => $validated['package'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'prescription_path' => $validated['prescription_path'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json(['success' => true, 'message' => 'Lab request submitted', 'data' => $labRequest], 201);
    }

    #[OA\Get(
        path: "/lab-options",
        summary: "Get available lab packages and tests",
        tags: ["Lab Requests"],
        responses: [
            new OA\Response(response: 200, description: "Success")
        ]
    )]
    public function options(): JsonResponse
    {
        $packages = LabPackage::orderBy('id')->get();

        $tests = $packages->pluck('tests')->flatten()->unique()->values()->all();

        return response()->json(['success' => true, 'packages' => $packages, 'tests' => $tests]);
    }

    #[OA\Get(
        path: "/lab-tests",
        summary: "Get available lab test names",
        tags: ["Lab Requests"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\MediaType(
                    mediaType: "application/json",
                    schema: new OA\Schema(
                        type: "object",
                        properties: [
                            new OA\Property(property: "success", type: "boolean", example: true),
                            new OA\Property(
                                property: "tests",
                                type: "array",
                                items: new OA\Items(type: "string"),
                                example: [
                                    "KFT",
                                    "LFT",
                                    "Lipid profile",
                                    "S.electrolytes",
                                    "Thyroid profile",
                                    "Hba1c",
                                    "Vitamin B12",
                                    "Vitamin D3",
                                    "Iron profile",
                                    "MP (card)",
                                    "Widal test",
                                    "Dengue NS1 IgG & IgM",
                                    "S.creatinine"
                                ]
                            ),
                        ]
                    )
                )
            )
        ]
    )]
    public function tests(): JsonResponse
    {
        $tests = [
            'KFT',
            'LFT',
            'Lipid profile',
            'S.electrolytes',
            'Thyroid profile',
            'Hba1c',
            'Vitamin B12',
            'Vitamin D3',
            'Iron profile',
            'MP (card)',
            'Widal test',
            'Dengue NS1 IgG & IgM',
            'S.creatinine',
        ];

        return response()->json(['success' => true, 'tests' => $tests]);
    }

    #[OA\Get(
        path: "/lab-requests",
        summary: "Get paginated lab request list",
        tags: ["Lab Requests"],
        responses: [
            new OA\Response(response: 200, description: "Success")
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $labRequests = LabRequest::orderBy('created_at', 'desc')->paginate(20);
        return response()->json(['success' => true, 'data' => $labRequests]);
    }

    #[OA\Get(
        path: "/lab-requests/{id}",
        summary: "Get a specific lab request",
        tags: ["Lab Requests"],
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
        $labRequest = LabRequest::findOrFail($id);
        return response()->json(['success' => true, 'data' => $labRequest]);
    }
}
