<?php

namespace App\Http\Middleware;

use App\Models\PersonalAccessToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $bearer = $request->bearerToken();

        if (! $bearer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated. Bearer token required.',
            ], 401);
        }

        // Token format: "{id}|{plain}". Fall back to legacy "{plain}".
        [$id, $plain] = str_contains($bearer, '|')
            ? explode('|', $bearer, 2)
            : [null, $bearer];

        $hashed = hash('sha256', $plain);

        $tokenQuery = PersonalAccessToken::where('token', $hashed);
        if ($id !== null) {
            $tokenQuery->where('id', $id);
        }

        /** @var PersonalAccessToken|null $token */
        $token = $tokenQuery->first();

        if (! $token) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired token.',
            ], 401);
        }

        if ($token->expires_at && $token->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Token expired.',
            ], 401);
        }

        $user = $token->tokenable;
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Token owner not found.',
            ], 401);
        }

        if (property_exists($user, 'is_active') || isset($user->is_active)) {
            if ($user->is_active === false || $user->is_active === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Account is deactivated.',
                ], 403);
            }
        }

        $token->forceFill(['last_used_at' => now()])->save();

        if (method_exists($user, 'withAccessToken')) {
            $user->withAccessToken($token);
        }

        auth()->setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
