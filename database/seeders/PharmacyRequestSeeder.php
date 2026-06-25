<?php

namespace Database\Seeders;

use App\Models\PharmacyRequest;
use Illuminate\Database\Seeder;

class PharmacyRequestSeeder extends Seeder
{
    public function run(): void
    {
        $requests = [
            [
                'name' => 'Smita Patil',
                'email' => 'smita.patil@example.com',
                'phone' => '9876543213',
                'items' => 'Paracetamol 650mg, Ibuprofen 400mg',
                'notes' => 'Home delivery after 5 PM',
                'status' => 'pending',
            ],
            [
                'name' => 'Arun Mehta',
                'email' => 'arun.mehta@example.com',
                'phone' => '9876543214',
                'items' => 'Metformin 500mg, Atorvastatin 10mg',
                'notes' => 'Please include pharmacy overall discount options.',
                'status' => 'pending',
            ],
            [
                'name' => 'Swati Joshi',
                'email' => 'swati.joshi@example.com',
                'phone' => '9876543215',
                'items' => 'Cough syrup, Multivitamin',
                'notes' => 'Attach the prescription file if needed.',
                'status' => 'pending',
            ],
        ];

        foreach ($requests as $req) {
            PharmacyRequest::updateOrCreate(
                ['email' => $req['email'], 'name' => $req['name']],
                $req
            );
        }
    }
}
