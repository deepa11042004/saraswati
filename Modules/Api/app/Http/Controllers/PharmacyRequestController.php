<?php

namespace Modules\Api\Http\Controllers;

use App\Models\PharmacyRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use OpenApi\Attributes as OA;

class PharmacyRequestController extends Controller
{
    /**
     * @OA\Post(
     *   path="/pharmacy-requests",
     *   tags={"Pharmacy Requests"},
     *   summary="Create a new pharmacy request",
     *   @OA\RequestBody(required=true, @OA\JsonContent(
     *     required={"name","email","phone"},
     *     @OA\Property(property="name", type="string", example="John Doe"),
     *     @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *     @OA\Property(property="phone", type="string", example="1234567890"),
     *     @OA\Property(property="items", type="array", description="Optional list of medicines/tests", @OA\Items(type="string"), example={"Paracetamol 500mg","Amoxicillin 250mg"}),
     *     @OA\Property(property="notes", type="string", description="Optional additional notes", example="Deliver after 5 PM"),
     *     @OA\Property(property="prescription_image", type="string", format="binary", description="Optional prescription file upload")
     *   )),
     *   @OA\Response(response=201, description="Pharmacy request created"),
     *   @OA\Response(response=422, description="Validation failed")
     * )
     */
    #[OA\Post(
        path: "/pharmacy-requests",
        summary: "Create a new pharmacy request",
        tags: ["Pharmacy Requests"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name", "email", "phone"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "John Doe"),
                    new OA\Property(property: "email", type: "string", format: "email", example: "john@example.com"),
                    new OA\Property(property: "phone", type: "string", example: "1234567890"),
                    new OA\Property(property: "items", type: "array", items: new OA\Items(type: "string"), example: ["Paracetamol 500mg", "Amoxicillin 250mg"]),
                    new OA\Property(property: "notes", type: "string", example: "Deliver after 5 PM"),
                    new OA\Property(property: "prescription_image", type: "string", format: "binary")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Pharmacy request created"),
            new OA\Response(response: 422, description: "Validation failed")
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'items' => 'nullable|string',
            'notes' => 'nullable|string',
            'prescription_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($request->hasFile('prescription_image')) {
            $validated['prescription_path'] = $request->file('prescription_image')->store('pharmacy-prescriptions', 'public');
        }

        $pharmacyRequest = PharmacyRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'items' => $validated['items'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'prescription_path' => $validated['prescription_path'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json(['success' => true, 'message' => 'Pharmacy request submitted', 'data' => $pharmacyRequest], 201);
    }

    #[OA\Get(
        path: "/pharmacy-requests",
        summary: "Get paginated pharmacy request list",
        tags: ["Pharmacy Requests"],
        responses: [
            new OA\Response(response: 200, description: "Success")
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $pharmacyRequests = PharmacyRequest::orderBy('created_at', 'desc')->paginate(20);
        return response()->json(['success' => true, 'data' => $pharmacyRequests]);
    }

    #[OA\Get(
        path: "/pharmacy-requests/{id}",
        summary: "Get a specific pharmacy request",
        tags: ["Pharmacy Requests"],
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
        $pharmacyRequest = PharmacyRequest::findOrFail($id);
        return response()->json(['success' => true, 'data' => $pharmacyRequest]);
    }
}
