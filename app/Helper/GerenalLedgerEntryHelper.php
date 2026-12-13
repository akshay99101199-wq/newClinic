<?php

namespace App\Helper;

use App\Helper\CommonHelper;
use App\Models\GerenalLedger;
use Exception;

class GerenalLedgerEntryHelper
{
    public static function gerenalLedgerEntry(
        $date, $serialNo, $type, $membership, $accountNo, $name, $groupCode,$ledgerCode,
        $id, $formName,$txnType, $debitAmount, $creditAmount, $entryMode, $narration,
        $voucherNo,$vouId,$branchId,$financialYearId,$userId
    ){
        GerenalLedger::create([
            'txn_Date' => CommonHelper::dateFormatter($date),
            'serialNo' => $serialNo,
            'member_type' => $type,
            'membership_no' => $membership,
            'account_no' => $accountNo,
            'account_name' => $name,
            'group_code' => $groupCode,
            'legder_code' => $ledgerCode,
            'reference_id' => $id,
            'form_name' => $formName,
            'transcaion_type' => $txnType,
            'dr_amount' => $debitAmount,
            'cr_amount' => $creditAmount,
            'txnType' => $entryMode,
            'narration' => $narration,
            'status' => '1',
            'fyear_Id' => $financialYearId,
            'created_Id' => $userId,
            'updated_Id' => null,
            'approved_Id' => null,
            'branch_id' => $branchId,
            'created_at' => now(),
            'updated_at' => now(),
            'voucher_no' => $voucherNo,
            'vou_id' => $vouId,
        ]);
    }

    public static function gerenalLedgerUpdateEntry(
        $date, $serialNo, $type, $membership, $accountNo, $name, $groupCode,$ledgerCode,
        $id, $formName,$txnType, $debitAmount, $creditAmount, $entryMode, $narration,$vNo,
        $branchId,$financialYearId,$userId
    ){
        $gerenalLedger = GerenalLedger::whereNull('deleted_at')->where('serialNo',$serialNo)->first();
        if(!$gerenalLedger) throw new Exception('GL Entry Not Found');


        GerenalLedger::whereNull('deleted_at')->where('serialNo',$serialNo)->update([
            'txn_Date' => CommonHelper::dateFormatter($date),
            'member_type' => $type,
            'membership_no' => $membership,
            'account_no' => $accountNo,
            'account_name' => $name,
            'group_code' => $groupCode,
            'legder_code' => $ledgerCode,
            'reference_id' => $id,
            'form_name' => $formName,
            'transcaion_type' => $txnType,
            'dr_amount' => $debitAmount,
            'cr_amount' => $creditAmount,
            'txnType' => $entryMode,
            'narration' => $narration,
            'status' => '1',
            'fyear_Id' => $financialYearId,
            'updated_Id' => $userId,
            'approved_Id' => null,
            'branch_id' => $branchId,
            'updated_at' => now(),
            'voucher_no' => $vNo,
        ]);
    }
}
