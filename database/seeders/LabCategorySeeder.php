<?php

namespace Database\Seeders;

use App\Models\LabCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LabCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('lab_categories')->truncate();
        DB::table('lab_categories')->insert([
            ['id' => 1, 'name' => 'Hematology', 'slug' => 'hematology', 'status' => 1, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Biochemistry', 'slug' => 'biochemistry', 'status' => 1, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Serology', 'slug' => 'serology', 'status' => 1, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'Urine Analysis', 'slug' => 'urine-analysis', 'status' => 1, 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
