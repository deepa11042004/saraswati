<?php

namespace Modules\Api\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ContactController extends Controller
{
    /**
     * @OA\Post(
     *   path="/contact",
     *   tags={"Contact"},
     *   summary="Submit a contact message",
     *   @OA\RequestBody(required=true, @OA\JsonContent(
     *     required={"name","email","message"},
     *     @OA\Property(property="name", type="string"),
     *     @OA\Property(property="email", type="string", format="email"),
     *     @OA\Property(property="phone", type="string"),
     *     @OA\Property(property="subject", type="string"),
     *     @OA\Property(property="message", type="string")
     *   )),
     *   @OA\Response(response=201, description="Message sent"),
     *   @OA\Response(response=422, description="Validation failed")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $validated['status'] = 'unread';
        $contact = ContactMessage::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Your message has been sent. We will get back to you shortly.',
            'data'    => ['id' => $contact->id],
        ], 201);
    }
}
