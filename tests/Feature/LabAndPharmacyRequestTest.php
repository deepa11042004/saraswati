<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabAndPharmacyRequestTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function lab_request_can_be_created_via_api_endpoint()
    {
        $response = $this->postJson('/api/lab-requests', [
            'name' => 'Test Patient',
            'email' => 'test@example.com',
            'phone' => '123456789',
            'tests' => ['CBC', 'Blood sugar'],
            'package' => '1.0',
            'notes' => 'Please schedule morning',
        ]);

        $response->assertStatus(201)->assertJson(['success' => true]);
        $this->assertDatabaseHas('lab_requests', ['email' => 'test@example.com', 'status' => 'pending']);
    }

    /** @test */
    public function pharmacy_request_can_be_created_via_api_endpoint()
    {
        $response = $this->postJson('/api/pharmacy-requests', [
            'name' => 'Test Patient',
            'email' => 'test2@example.com',
            'phone' => '987654321',
            'items' => 'Paracetamol 500mg x10',
            'notes' => 'Need express delivery',
        ]);

        $response->assertStatus(201)->assertJson(['success' => true]);
        $this->assertDatabaseHas('pharmacy_requests', ['email' => 'test2@example.com', 'status' => 'pending']);
    }
}
