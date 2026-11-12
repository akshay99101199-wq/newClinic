<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupMasterTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
        DB::table('group_masters')->truncate();

        DB::table('group_masters')->insert([

            // ================= ASSETS =================

            ['serialNo'=>'Group1', 'group_name'=>'Current Assets', 'group_code'=>'AST001', 'group_type'=>'Asset', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group2', 'group_name'=>'Fixed Assets', 'group_code'=>'AST002', 'group_type'=>'Asset', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group3', 'group_name'=>'Investments', 'group_code'=>'AST003', 'group_type'=>'Asset', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group4', 'group_name'=>'Loans & Advances (Asset)', 'group_code'=>'AST004', 'group_type'=>'Asset', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group5', 'group_name'=>'Deposits (Asset)', 'group_code'=>'AST005', 'group_type'=>'Asset', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group6', 'group_name'=>'Bank Accounts', 'group_code'=>'AST006', 'group_type'=>'Asset', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group7', 'group_name'=>'Cash-in-Hand', 'group_code'=>'AST007', 'group_type'=>'Asset', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group8', 'group_name'=>'Sundry Debtors', 'group_code'=>'AST008', 'group_type'=>'Asset', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group9', 'group_name'=>'Stock-in-Hand', 'group_code'=>'AST009', 'group_type'=>'Asset', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group10', 'group_name'=>'Other Current Assets', 'group_code'=>'AST010', 'group_type'=>'Asset', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],

            // ================= LIABILITIES =================

            ['serialNo'=>'Group11', 'group_name'=>'Current Liabilities', 'group_code'=>'LIB001', 'group_type'=>'Liability', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group12', 'group_name'=>'Sundry Creditors', 'group_code'=>'LIB002', 'group_type'=>'Liability', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group13', 'group_name'=>'Duties & Taxes', 'group_code'=>'LIB003', 'group_type'=>'Liability', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group14', 'group_name'=>'Provisions', 'group_code'=>'LIB004', 'group_type'=>'Liability', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group15', 'group_name'=>'Loans (Liability)', 'group_code'=>'LIB005', 'group_type'=>'Liability', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group16', 'group_name'=>'Secured Loans', 'group_code'=>'LIB006', 'group_type'=>'Liability', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group17', 'group_name'=>'Unsecured Loans', 'group_code'=>'LIB007', 'group_type'=>'Liability', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group18', 'group_name'=>'Other Current Liabilities', 'group_code'=>'LIB008', 'group_type'=>'Liability', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],

            // ================= CAPITAL =================

            ['serialNo'=>'Group19', 'group_name'=>'Capital Account', 'group_code'=>'CAP001', 'group_type'=>'Capital', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group20', 'group_name'=>'Reserves & Surplus', 'group_code'=>'CAP002', 'group_type'=>'Capital', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],

            // ================= PURCHASE & SALES =================

            ['serialNo'=>'Group21', 'group_name'=>'Purchase Accounts', 'group_code'=>'TRD001', 'group_type'=>'Trading', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group22', 'group_name'=>'Sales Accounts', 'group_code'=>'TRD002', 'group_type'=>'Trading', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group23', 'group_name'=>'Purchase Returns', 'group_code'=>'TRD003', 'group_type'=>'Trading', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],
            ['serialNo'=>'Group24', 'group_name'=>'Sales Returns', 'group_code'=>'TRD004', 'group_type'=>'Trading', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],

            // ================= DIRECT EXPENSES =================

            ['serialNo'=>'Group25', 'group_name'=>'Direct Expenses', 'group_code'=>'EXP001', 'group_type'=>'Expenses', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],

            // ================= INDIRECT EXPENSES =================

            ['serialNo'=>'Group26', 'group_name'=>'Indirect Expenses', 'group_code'=>'EXP002', 'group_type'=>'Expenses', 'group_nature'=>'Dr', 'status'=>1, 'can_change'=>'No'],

            // ================= DIRECT INCOME =================

            ['serialNo'=>'Group27', 'group_name'=>'Direct Income', 'group_code'=>'INC001', 'group_type'=>'Income', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],

            // ================= INDIRECT INCOME =================

            ['serialNo'=>'Group28', 'group_name'=>'Indirect Income', 'group_code'=>'INC002', 'group_type'=>'Income', 'group_nature'=>'Cr', 'status'=>1, 'can_change'=>'No'],

        ]);

    }
}
