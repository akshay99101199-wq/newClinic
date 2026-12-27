<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        $this->call([
            RoleTableSeeder::class,
            UserTableSeeder::class,
            FinancialTableSeeder::class,
            GerenalSettingSeeder::class,
            CompanySeeder::class,
            GroupMasterTableSeeder::class,
            LedgerMasterSeeder::class,
            AssignPerimissionTableSeeder::class,
            LabCategorySeeder::class,
            LabTestSeeder::class,
            LabTestParameterSeeder::class,
            LabTestReferenceSeeder::class,
        ]);
    }
}
