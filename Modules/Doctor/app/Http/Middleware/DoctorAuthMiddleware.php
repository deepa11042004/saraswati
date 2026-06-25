<?php

namespace Modules\Doctor\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DoctorAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('doctor_id') || !session('doctor_id')) {
            return redirect()->route('doctor.login')->with('error', 'Please login to access your portal.');
        }
        return $next($request);
    }
}
