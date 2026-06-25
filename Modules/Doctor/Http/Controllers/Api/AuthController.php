<?php

namespace Modules\Doctor\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Doctor\Services\DoctorAuthService;

/**
 * @OA\Tag(name="Doctor Auth", description="Doctor authentication endpoints")
 */
class AuthController extends Controller
{
    public function __construct(private DoctorAuthService $authService) {}

    /**
     * @OA\Post(
     *   path="/api/doctor/login",
     *   tags={"Doctor Auth"},
     *   summary="Doctor login",
     *   @OA\RequestBody(required=true, @OA\JsonContent(required={"email","password"},
     *     @OA\Property(property="email", type="string", example="doctor@hospital.com"),
     *     @OA\Property(property="password", type="string", example="password123")
     *   )),
     *   @OA\Response(response=200, description="Login successful"),
     *   @OA\Response(response=401, description="Invalid credentials")
     * )
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $result = $this->authService->loginAndGetToken($request->email, $request->password);

        if (!$result) {
            return response()->json(['success' => false, 'message' => 'Invalid credentials or account is inactive.'], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data'    => $result,
        ]);
    }
}
