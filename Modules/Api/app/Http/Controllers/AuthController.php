<?php

namespace Modules\Api\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Auth", description: "Mobile authentication: login, register, forgot/reset password")]
class AuthController extends Controller
{
    #[OA\Post(
        path: "/auth/register",
        summary: "Register a new patient account",
        description: "Creates a new user account with role=user. Returns the user profile and a bearer token to use for authenticated calls.",
        tags: ["Auth"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name", "email", "phone", "password"],
                properties: [
                    new OA\Property(property: "name",     type: "string",  example: "John Doe",          description: "Full name"),
                    new OA\Property(property: "email",    type: "string",  format: "email", example: "john@example.com"),
                    new OA\Property(property: "phone",    type: "string",  example: "+91 9876543210", description: "Phone number, India format recommended"),
                    new OA\Property(property: "password", type: "string",  format: "password", minLength: 8, example: "Secret@123"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Account created",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "message", type: "string", example: "Account created successfully"),
                        new OA\Property(property: "data", properties: [
                            new OA\Property(property: "user",       ref: "#/components/schemas/AuthUser"),
                            new OA\Property(property: "token",      type: "string", example: "1|XyZ...60chars"),
                            new OA\Property(property: "token_type", type: "string", example: "Bearer"),
                        ], type: "object"),
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation failed"),
        ]
    )]
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'phone'    => 'required|string|max:50',
            'password' => 'required|string|min:8|max:255',
        ]);

        // Phone is the login identifier, so it must be unique (format-tolerant: last 10 digits).
        $digits = $this->normalizePhone($validated['phone']);
        if ($digits !== '' && User::whereRaw(
            "RIGHT(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '+', ''), '-', ''), 10) = ?",
            [$digits]
        )->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'The mobile number has already been registered.',
                'errors'  => ['phone' => ['The mobile number has already been registered.']],
            ], 422);
        }

        $user = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'phone'     => $validated['phone'],
            'password'  => Hash::make($validated['password']),
            'role'      => 'user',
            'is_active' => true,
        ]);

        $token = $user->createToken('mobile');

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully',
            'data'    => [
                'user'       => $this->presentUser($user),
                'token'      => $token['plain_text'],
                'token_type' => 'Bearer',
            ],
        ], 201);
    }

    #[OA\Post(
        path: "/auth/login",
        summary: "Log in with mobile number and password",
        description: "Authenticates an existing user by mobile number. Phone matching is format-tolerant (last 10 digits), so '+91 9876543210', '+919876543210' and '9876543210' all resolve to the same account. Returns the user profile and a bearer token.",
        tags: ["Auth"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["phone", "password"],
                properties: [
                    new OA\Property(property: "phone",    type: "string", example: "9876543210", description: "Mobile number. Accepts +91 / spaces; matched on the last 10 digits. 'mobile' is accepted as an alias."),
                    new OA\Property(property: "password", type: "string", format: "password", example: "Secret@123"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Login success",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "message", type: "string", example: "Login successful"),
                        new OA\Property(property: "data", properties: [
                            new OA\Property(property: "user",       ref: "#/components/schemas/AuthUser"),
                            new OA\Property(property: "token",      type: "string", example: "1|XyZ...60chars"),
                            new OA\Property(property: "token_type", type: "string", example: "Bearer"),
                        ], type: "object"),
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Invalid credentials"),
            new OA\Response(response: 403, description: "Account deactivated"),
            new OA\Response(response: 422, description: "Validation failed"),
        ]
    )]
    public function login(Request $request): JsonResponse
    {
        // Accept `phone` (preferred) or `mobile` as an alias for the mobile-number field.
        if (! $request->filled('phone') && $request->filled('mobile')) {
            $request->merge(['phone' => $request->input('mobile')]);
        }

        $validated = $request->validate([
            'phone'    => 'required|string|max:50',
            'password' => 'required|string',
        ]);

        $digits = $this->normalizePhone($validated['phone']);

        /** @var User|null $user */
        $user = null;
        if ($digits !== '') {
            // Format-tolerant match: strip spaces/+ and compare the last 10 digits.
            $user = User::whereRaw(
                "RIGHT(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '+', ''), '-', ''), 10) = ?",
                [$digits]
            )->first();
        }

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid mobile number or password.',
            ], 401);
        }

        if ($user->is_active === false || $user->is_active === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is deactivated. Please contact support.',
            ], 403);
        }

        $token = $user->createToken('mobile');

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data'    => [
                'user'       => $this->presentUser($user),
                'token'      => $token['plain_text'],
                'token_type' => 'Bearer',
            ],
        ]);
    }

    #[OA\Post(
        path: "/auth/forgot-password",
        summary: "Send password reset link to email",
        description: "Generates a password reset token for the given email and (in non-local env) emails a reset link. Always returns 200 to avoid leaking which emails are registered.",
        tags: ["Auth"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email"],
                properties: [
                    new OA\Property(property: "email", type: "string", format: "email", example: "john@example.com"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Reset link issued (if account exists)",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "message", type: "string", example: "If the email is registered, a reset link has been sent."),
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation failed"),
        ]
    )]
    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($user) {
            $token = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'email'      => $user->email,
                    'token'      => Hash::make($token),
                    'created_at' => now(),
                ]
            );

            // Reset URL — frontend (web or deep link) handles email+token from query string.
            // Configure via FRONTEND_RESET_URL in .env, e.g.
            //   FRONTEND_RESET_URL=https://app.saraswatihospital.com/reset-password
            //   FRONTEND_RESET_URL=saraswati://reset-password   (mobile deep link)
            $base = config('app.frontend_reset_url')
                ?: rtrim((string) config('app.url'), '/') . '/reset-password';
            $base       = rtrim($base, '/');
            $resetUrl   = $base . '?' . http_build_query(['email' => $user->email, 'token' => $token]);
            $appName    = config('app.name', 'Saraswati Hospital');
            $expireMins = (int) config('auth.passwords.users.expire', 60);

            $body = "Hi {$user->name},\n\n"
                  . "We received a request to reset your {$appName} password.\n\n"
                  . "Reset your password: {$resetUrl}\n\n"
                  . "This link is valid for {$expireMins} minutes. "
                  . "If you did not request this, you can safely ignore this email.";

            try {
                \Illuminate\Support\Facades\Mail::raw(
                    $body,
                    function ($message) use ($user, $appName) {
                        $message->to($user->email)
                                ->subject($appName . ' - Password Reset');
                    }
                );
            } catch (\Throwable $e) {
                // Swallow mail failures so the API stays consistent.
                report($e);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'If the email is registered, a reset link has been sent.',
        ]);
    }

    #[OA\Post(
        path: "/auth/reset-password",
        summary: "Reset password using token from email",
        tags: ["Auth"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email", "token", "password"],
                properties: [
                    new OA\Property(property: "email",    type: "string", format: "email"),
                    new OA\Property(property: "token",    type: "string", description: "Token from the reset email"),
                    new OA\Property(property: "password", type: "string", format: "password", minLength: 8),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Password reset successful"),
            new OA\Response(response: 400, description: "Invalid or expired token"),
            new OA\Response(response: 422, description: "Validation failed"),
        ]
    )]
    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'token'    => 'required|string',
            'password' => 'required|string|min:8|max:255',
        ]);

        $row = DB::table('password_reset_tokens')->where('email', $validated['email'])->first();

        if (! $row || ! Hash::check($validated['token'], $row->token)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset token.',
            ], 400);
        }

        // Tokens expire after `auth.passwords.users.expire` minutes (default 60).
        $expireMinutes = (int) config('auth.passwords.users.expire', 60);
        if (now()->diffInMinutes($row->created_at) > $expireMinutes) {
            return response()->json([
                'success' => false,
                'message' => 'Reset token has expired. Please request a new one.',
            ], 400);
        }

        $user = User::where('email', $validated['email'])->first();
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Account not found.',
            ], 400);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        // Invalidate every existing token so other devices have to log in again.
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password has been reset. Please log in with your new password.',
        ]);
    }

    #[OA\Get(
        path: "/auth/me",
        summary: "Get currently authenticated user",
        tags: ["Auth"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Authenticated user",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "data", ref: "#/components/schemas/AuthUser"),
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated"),
        ]
    )]
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $this->presentUser($request->user()),
        ]);
    }

    #[OA\Post(
        path: "/auth/logout",
        summary: "Revoke the current bearer token",
        tags: ["Auth"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Logged out"),
            new OA\Response(response: 401, description: "Unauthenticated"),
        ]
    )]
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        $token = method_exists($user, 'currentAccessToken') ? $user->currentAccessToken() : null;
        if ($token) {
            $token->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }

    /**
     * Reduce a phone number to its last 10 digits for format-tolerant matching.
     * "+91 9876543210" / "+919876543210" / "9876543210" all become "9876543210".
     */
    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        return strlen($digits) > 10 ? substr($digits, -10) : $digits;
    }

    private function presentUser(User $user): array
    {
        return [
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'phone'      => $user->phone,
            'role'       => $user->role,
            'avatar'     => $user->avatar,
            'is_active'  => (bool) $user->is_active,
            'created_at' => $user->created_at,
        ];
    }
}

#[OA\Schema(
    schema: "AuthUser",
    type: "object",
    properties: [
        new OA\Property(property: "id",         type: "integer", example: 1),
        new OA\Property(property: "name",       type: "string",  example: "John Doe"),
        new OA\Property(property: "email",      type: "string",  format: "email", example: "john@example.com"),
        new OA\Property(property: "phone",      type: "string",  example: "+91 9876543210"),
        new OA\Property(property: "role",       type: "string",  example: "user"),
        new OA\Property(property: "avatar",     type: "string",  nullable: true),
        new OA\Property(property: "is_active",  type: "boolean", example: true),
        new OA\Property(property: "created_at", type: "string",  format: "date-time"),
    ]
)]
class AuthUserSchema {}
