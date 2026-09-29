<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->truncate();
        DB::table('users')->insert([
            [
                'emp_code' => 'EMP001',
                'name' => 'Super Admin',
                'mobile' => '8894433572',
                'email' => 'vckthakur277@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('1234567890'),
                'role_id' => '1',
                'parent_id' => '1',
                'clinic_id' => '1',
                'status' => 'active',
                'address' => 'solan',
                'gender' => 'Male',
                'city' => 'Solan',
                'state' => 'Himachal Pradesh',
                'pincode' => '173212',
                'pancard' => '12345678',
                'aadharcard' => '123456789123',
                'pancardpic' => null,
                'aadharcardpic' => null,
                'aadharcardbackpic' => null,
                'profile' => null,
                'signature' => null,
                'remark' => null,
                'resetpwd' => null,
                'account' => null,
                'bank' => null,
                'ifsc' => null,
                'passwordold' => null,
                'otpdate' => null,
                'otpresend' => null,
                'otpverify' => null,
                'otp_expire' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
