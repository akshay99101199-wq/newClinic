<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabTestParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('lab_test_parameters')->truncate();
        DB::table('lab_test_parameters')->insert([
            ['id' => 1, 'test_id' => 1, 'parameter_name' => 'Hb', 'group_name' => null, 'unit' => 'gm/dl', 'input_type' => 'numeric', 'dropdown_options' => null, 'sort_order' => 1, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'test_id' => 1, 'parameter_name' => 'TLC', 'group_name' => null, 'unit' => '/cumm.', 'input_type' => 'numeric', 'dropdown_options' => null, 'sort_order' => 2, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'test_id' => 1, 'parameter_name' => 'Polymorphs', 'group_name' => 'DLC', 'unit' => '%', 'input_type' => 'numeric', 'dropdown_options' => null, 'sort_order' => 3, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'test_id' => 1, 'parameter_name' => 'Lymphocytes', 'group_name' => 'DLC', 'unit' => '%', 'input_type' => 'numeric', 'dropdown_options' => null, 'sort_order' => 4, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'test_id' => 1, 'parameter_name' => 'Monocytes', 'group_name' => 'DLC', 'unit' => '%', 'input_type' => 'numeric', 'dropdown_options' => null, 'sort_order' => 5, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'test_id' => 1, 'parameter_name' => 'Eosinophils', 'group_name' => 'DLC', 'unit' => '%', 'input_type' => 'numeric', 'dropdown_options' => null, 'sort_order' => 6, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'test_id' => 1, 'parameter_name' => 'Basophils', 'group_name' => 'DLC', 'unit' => '%', 'input_type' => 'numeric', 'dropdown_options' => null, 'sort_order' => 7, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'test_id' => 1, 'parameter_name' => 'Total RBCs Count', 'group_name' => null, 'unit' => 'million/cumm', 'input_type' => 'numeric', 'dropdown_options' => null, 'sort_order' => 8, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
