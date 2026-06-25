<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Core / auth
            AdminSeeder::class,

            // Master data (order matters for foreign keys)
            DepartmentSeeder::class,
            DoctorSeeder::class,
            ScheduleSeeder::class,
            DoctorSlotSeeder::class,

            // People
            PatientSeeder::class,
            StaffSeeder::class,

            // Transactions
            AppointmentSeeder::class,
            BillingSeeder::class,

            // Lab & pharmacy
            LabPackageSeeder::class,
            LabRequestSeeder::class,
            PharmacyRequestSeeder::class,

            // Content / website
            GallerySeeder::class,
            ContactMessageSeeder::class,
        ]);
    }
}
