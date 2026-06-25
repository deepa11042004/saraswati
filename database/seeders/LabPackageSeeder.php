<?php

namespace Database\Seeders;

use App\Models\LabPackage;
use Illuminate\Database\Seeder;

class LabPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            ['code' => '1.0', 'label' => 'Package 1.0', 'price' => 1500, 'tests' => ['CBC', 'Blood sugar', 'KFT', 'LFT', 'Lipid profile', 'S.electrolytes']],
            ['code' => '1.1', 'label' => 'Package 1.1', 'price' => 1850, 'tests' => ['CBC', 'Blood sugar', 'KFT', 'LFT', 'Lipid profile', 'S.electrolytes', 'Thyroid profile']],
            ['code' => '1.2', 'label' => 'Package 1.2', 'price' => 2150, 'tests' => ['CBC', 'Blood sugar', 'KFT', 'LFT', 'Lipid profile', 'S.electrolytes', 'Thyroid profile', 'Hba1c']],
            ['code' => '1.3', 'label' => 'Package 1.3', 'price' => 3000, 'tests' => ['CBC', 'Blood sugar', 'KFT', 'LFT', 'Lipid profile', 'S.electrolytes', 'Thyroid profile', 'Hba1c', 'Vitamin B12', 'Vitamin D3', 'Iron profile']],
            ['code' => '1.4', 'label' => 'Package 1.4', 'price' => 1400, 'tests' => ['CBC', 'Blood sugar', 'MP (card)', 'Widal test', 'Dengue NS1 IgG & IgM', 'S.creatinine']],
        ];

        foreach ($packages as $package) {
            LabPackage::updateOrCreate(['code' => $package['code']], $package);
        }
    }
}
