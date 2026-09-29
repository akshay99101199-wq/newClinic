<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GerenalSettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('gerenal_settings')->truncate();
        DB::table('gerenal_settings')->insert([
            ['name' => 'Login With Otp','type' => 'loginotp','value' => 'yes','created_at' => now(),'updated_at' => now()],
        ]);
    }
}
