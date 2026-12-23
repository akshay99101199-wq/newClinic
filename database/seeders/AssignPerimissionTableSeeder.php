<?php

namespace Database\Seeders;

use App\Models\AssignPerimission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AssignPerimissionTableSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'Role' => ['create','read','edit','delete'],
            'Company' => ['create','read','edit','delete'],
            'GroupMaster' => ['create','read','edit','delete'],
            'LedgerMaster' => ['create','read','edit','delete'],
            'FinacialYear' => ['create','read','edit','delete'],
            'Department' => ['create','read','edit','delete'],
            'Patient' => ['create','read','edit','delete'],
            'AssignPermission' => ['create','read','edit','delete'],
            'Employee' => ['create','read','edit','delete'],
        ];

        Schema::disableForeignKeyConstraints();
        DB::table('user_permissions')->truncate();
        DB::table('assign_perimissions')->truncate();

        Schema::enableForeignKeyConstraints();
        AssignPerimission::truncate();
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                AssignPerimission::firstOrCreate([
                    'module_name' => $module.'.'.$action
                ]);
            }
        }
    }
}
