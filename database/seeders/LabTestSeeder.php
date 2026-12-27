<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('lab_tests')->truncate();
        DB::table('lab_tests')->insert([
            ['id' => 1, 'category_id' => 1, 'test_name' => 'COMPLETE BLOOD COUNT (CBC)', 'short_code' => 'CBC', 'price' => 300.00, 'sample_type' => 'Blood (EDTA)', 'tat_hours' => 4, 'is_package' => 0, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'category_id' => 2, 'test_name' => 'Blood Sugar Fasting', 'short_code' => 'BSF', 'price' => 100.00, 'sample_type' => 'Blood (Fluoride)', 'tat_hours' => 2, 'is_package' => 0, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
