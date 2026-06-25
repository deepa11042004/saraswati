<?php

namespace Modules\Patient\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PatientAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('patient_id') || !session('patient_id')) {
            return redirect()->route('patient.login')->with('error', 'Please login to access your portal.');
        }
        return $next($request);
    }
}
