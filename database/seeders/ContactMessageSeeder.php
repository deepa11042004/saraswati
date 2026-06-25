<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            ['name' => 'Rohit Sharma', 'email' => 'rohit.sharma@example.com', 'phone' => '9833000001', 'patient_type' => 'New Patient', 'subject' => 'Appointment enquiry', 'message' => 'I would like to know the OPD timings for cardiology.', 'status' => 'unread'],
            ['name' => 'Priya Nair', 'email' => 'priya.nair@example.com', 'phone' => '9833000002', 'patient_type' => 'Returning Patient', 'subject' => 'Lab report', 'message' => 'When will my blood test report be ready?', 'status' => 'read'],
            ['name' => 'Vivek Anand', 'email' => 'vivek.anand@example.com', 'phone' => '9833000003', 'patient_type' => 'Other', 'subject' => 'Feedback', 'message' => 'Great service from the staff. Thank you!', 'status' => 'replied'],
            ['name' => 'Kavita Reddy', 'email' => 'kavita.reddy@example.com', 'phone' => '9833000004', 'patient_type' => 'New Patient', 'subject' => 'Insurance', 'message' => 'Do you accept cashless insurance for surgery?', 'status' => 'unread'],
        ];

        foreach ($messages as $msg) {
            ContactMessage::updateOrCreate(
                ['email' => $msg['email'], 'subject' => $msg['subject']],
                $msg
            );
        }
    }
}
