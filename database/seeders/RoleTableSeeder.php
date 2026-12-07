<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->truncate();
        DB::table('roles')->insert([
            ['name' => 'Super Admin','slug' => 'superadmin','created_at' => now(),'updated_at' => now()],
            ['name' => 'Customer','slug' => 'customer','created_at' => now(),'updated_at' => now()],
            ['name' => 'Admin','slug' => 'admin','created_at' => now(),'updated_at' => now()],
            ['name' => 'Doctor','slug' => 'doctor','created_at' => now(),'updated_at' => now()],
            ['name' => 'Accountant','slug' => 'accountant','created_at' => now(),'updated_at' => now()],
            ['name' => 'Nurse','slug' => 'nurse','created_at' => now(),'updated_at' => now()],
        ]);
    }
}
