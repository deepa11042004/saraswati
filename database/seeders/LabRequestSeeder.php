<?php

namespace Database\Seeders;

use App\Models\LabRequest;
use Illuminate\Database\Seeder;

class LabRequestSeeder extends Seeder
{
    public function run(): void
    {
        $requests = [
            [
                'name' => 'Rakesh Sharma',
                'email' => 'rakesh.sharma@example.com',
                'phone' => '9876543210',
                'package' => 'Full Body Check',
                'tests' => ['CBC', 'LFT', 'KFT'],
                'notes' => 'Preferred morning slot. Fasted sample required.',
                'status' => 'pending',
            ],
            [
                'name' => 'Anita Kumar',
                'email' => 'anita.kumar@example.com',
                'phone' => '9876543211',
                'package' => 'Diabetes Panel',
                'tests' => ['Blood sugar', 'HbA1c'],
                'notes' => 'Provide digital report',
                'status' => 'pending',
            ],
            [
                'name' => 'Naveen Singh',
                'email' => 'naveen.singh@example.com',
                'phone' => '9876543212',
                'tests' => ['Thyroid profile', 'Vitamin D3'],
                'notes' => 'No package, custom tests only.',
                'status' => 'pending',
            ],
        ];

        foreach ($requests as $req) {
            LabRequest::updateOrCreate(
                ['email' => $req['email'], 'name' => $req['name']],
                $req
            );
        }
    }
}
