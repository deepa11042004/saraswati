<?php

namespace Modules\Api\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use OpenApi\Attributes as OA;

class GalleryController extends Controller
{
    #[OA\Get(
        path: "/galleries",
        summary: "List all active gallery images",
        tags: ["Gallery"],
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
        $galleries = Gallery::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn (Gallery $gallery) => $this->transform($gallery));

        return response()->json(['success' => true, 'data' => $galleries]);
    }

    #[OA\Get(
        path: "/galleries/{id}",
        summary: "Get a single gallery image",
        tags: ["Gallery"],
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
        $gallery = Gallery::where('is_active', true)->findOrFail($id);

        return response()->json(['success' => true, 'data' => $this->transform($gallery)]);
    }

    /**
     * Shape a gallery row for the API, exposing a ready-to-use absolute image URL.
     */
    private function transform(Gallery $gallery): array
    {
        // Filenames may contain spaces/parentheses; encode each path segment so the
        // resulting URL is valid for strict HTTP/mobile image clients.
        $encodedPath = implode('/', array_map('rawurlencode', explode('/', $gallery->image_path)));

        return [
            'id'         => $gallery->id,
            'title'      => $gallery->title,
            'image_path' => $gallery->image_path,
            'image_url'  => asset($encodedPath),
            'created_at' => $gallery->created_at,
        ];
    }
}
