<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'OPD', 'description' => 'Outpatient Department for consultation and diagnosis'],
            ['name' => 'Medicine dental surgery', 'description' => 'All kinds of dental care clinic'],
            ['name' => 'General Medicine', 'description' => 'Diagnosis and non-surgical treatment of diseases'],
            ['name' => 'Surgery', 'description' => 'Surgical procedures and operative care'],
            ['name' => 'X-Ray', 'description' => 'Radiology and diagnostic imaging services'],
            ['name' => 'IPD', 'description' => 'In-Patient Department for admitted patient care'],
        ];

        foreach ($departments as $department) {
            $department['slug'] = Str::slug($department['name']);
            Department::updateOrCreate(['name' => $department['name']], $department);
        }
    }
}
