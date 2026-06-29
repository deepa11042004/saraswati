<?php

namespace Modules\Api\Http\Controllers;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Schedule;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Saraswati Hospital API",
    version: "1.0.0",
    description: "REST API for Saraswati Hospital Management System. Used by the mobile app and third-party integrations.",
    contact: new OA\Contact(email: "admin@saraswatihospital.com")
)]
#[OA\Server(url: "/api", description: "API Server")]
#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT"
)]
#[OA\Tag(name: "Departments", description: "Hospital departments")]
#[OA\Tag(name: "Doctors", description: "Doctors listing")]
#[OA\Tag(name: "Appointments", description: "Appointment booking")]
#[OA\Tag(name: "Schedules", description: "Doctor schedules")]
#[OA\Tag(name: "Gallery", description: "Hospital gallery images")]
#[OA\Tag(name: "Contact", description: "Contact form")]
#[OA\Tag(name: "System", description: "Health check")]
class ApiBaseController extends Controller
{
    #[OA\Get(
        path: "/health",
        summary: "API health check",
        tags: ["System"]
    )]
    #[OA\Response(
        response: 200,
        description: "API is running",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "success", type: "boolean"),
                new OA\Property(property: "message", type: "string")
            ]
        )
    )]
    public function health(): JsonResponse
    {
        return response()->json([
            'success'   => true,
            'message'   => 'Saraswati Hospital API is running',
            'version'   => '1.0.0',
            'timestamp' => now(),
        ]);
    }
}
