<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinancialTableSeeder extends Seeder
{

    public function run(): void
    {
        DB::table('financial_years')->truncate();
        DB::table('financial_years')->insert([
            [
                'fy_name' => '2025-26',
                'start_date' => '2025-04-01',
                'end_date' => '2026-03-31',
                'audit_performed' => 'No',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
