<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabTestReferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('lab_refernce_ranges')->truncate();
        DB::table('lab_refernce_ranges')->insert([
            ['id' => 1, 'parameter_id' => 1, 'gender' => 'all', 'age' => 0,'min_value' => 12.000, 'max_value' => 16.000, 'text_range' => '12-16', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'parameter_id' => 2, 'gender' => 'all', 'age' => 0,'min_value' => 4000.000, 'max_value' => 10000.000, 'text_range' => '4000-10000', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'parameter_id' => 3, 'gender' => 'all', 'age' => 0,'min_value' => 40.000, 'max_value' => 75.000, 'text_range' => '40-75', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'parameter_id' => 4, 'gender' => 'all', 'age' => 0,'min_value' => 25.000, 'max_value' => 45.000, 'text_range' => '25-45', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'parameter_id' => 5, 'gender' => 'all', 'age' => 0,'min_value' => 0.000, 'max_value' => 8.000, 'text_range' => '00-08', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'parameter_id' => 6, 'gender' => 'all', 'age' => 0,'min_value' => 0.000, 'max_value' => 6.000, 'text_range' => '00-06', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'parameter_id' => 7, 'gender' => 'all', 'age' => 0,'min_value' => 0.000, 'max_value' => 1.000, 'text_range' => '00-01', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'parameter_id' => 8, 'gender' => 'all', 'age' => 0,'min_value' => 3.500, 'max_value' => 4.500, 'text_range' => '3.5-4.5', 'created_at' => now(), 'updated_at' => now()],
        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
