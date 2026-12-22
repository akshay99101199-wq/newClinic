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

            'RoleMaster' => ['create','read','edit','delete'],
            'BranchMaster' => ['create','read','edit','delete'],
            'Employee' => ['create','read','edit','delete'],
            'GroupMaster' => ['create','read','edit','delete'],
            'LedgerMaster' => ['create','read','edit','delete'],
            'FinacialYear' => ['create','read','edit','delete'],
            'EmployeeMaster' => ['create','read','edit','delete'],
            'AssignPermission' => ['create','read','edit','delete'],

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
