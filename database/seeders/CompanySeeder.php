<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('companies')->truncate();
        DB::table('companies')->insert([
            [
                'company_name' => 'Shivalik Clinic',
                'reg_no' => '123',
                'reg_date' => '2000-05-21',
                'phone_no' => '1234567890',
                'email_id' => 'test@gmail.com',
                'address' => 'Solan',
                'gst_no' => null,
                'pan_no' => null,
                'logo' => null,
                'closed_date' => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'company_name' => 'Shivalik Clinic',
                'reg_no' => '124',
                'reg_date' => '2002-05-21',
                'phone_no' => '1234567891',
                'email_id' => 'test2@gmail.com',
                'address' => 'Shimla',
                'gst_no' => null,
                'pan_no' => null,
                'logo' => null,
                'closed_date' => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
