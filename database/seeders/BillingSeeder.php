<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Billing;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class BillingSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::all();
        $appointments = Appointment::all();

        if ($patients->isEmpty()) {
            return;
        }

        $samples = [
            ['description' => 'Consultation + CBC test', 'amount' => 1500, 'discount' => 100, 'tax' => 70, 'payment_method' => 'Cash', 'status' => 'paid'],
            ['description' => 'Specialist consultation', 'amount' => 800, 'discount' => 0, 'tax' => 40, 'payment_method' => 'Card', 'status' => 'unpaid'],
            ['description' => 'Lab package 1.2', 'amount' => 2150, 'discount' => 150, 'tax' => 100, 'payment_method' => 'Online', 'status' => 'partial'],
            ['description' => 'X-Ray + consultation', 'amount' => 1200, 'discount' => 0, 'tax' => 60, 'payment_method' => 'Insurance', 'status' => 'paid'],
            ['description' => 'Surgery advance', 'amount' => 5000, 'discount' => 500, 'tax' => 225, 'payment_method' => 'Cash', 'status' => 'unpaid'],
        ];

        foreach ($samples as $i => $s) {
            $patient = $patients[$i % $patients->count()];
            $appointment = $appointments->isNotEmpty() ? $appointments[$i % $appointments->count()] : null;
            $total = $s['amount'] - $s['discount'] + $s['tax'];

            Billing::updateOrCreate(
                ['invoice_number' => 'INV-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT)],
                [
                    'patient_id' => $patient->id,
                    'appointment_id' => $appointment?->id,
                    'doctor_id' => $appointment?->doctor_id,
                    'description' => $s['description'],
                    'amount' => $s['amount'],
                    'discount' => $s['discount'],
                    'tax' => $s['tax'],
                    'total' => $total,
                    'payment_method' => $s['payment_method'],
                    'status' => $s['status'],
                    'billing_date' => now()->subDays($i)->format('Y-m-d'),
                    'due_date' => now()->addDays(15 - $i)->format('Y-m-d'),
                    'paid_date' => $s['status'] === 'paid' ? now()->subDays($i)->format('Y-m-d') : null,
                    'notes' => 'Auto-generated test invoice.',
                ]
            );
        }
    }
}
