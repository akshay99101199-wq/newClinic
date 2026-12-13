<?php

namespace App\Helper;

use App\Helper\CommonHelper;
use App\Models\VoucherNo;
use Exception;

class VoucherEntryHelder
{
    public static function voucherEntry($txnNo,$vNo,$date,$voucherType,$module,$type,$narration,$financialYearId,$branchId,$userId,$updatedId,$approvedId){
        return VoucherNo::create([
            'txnNo' => $txnNo,
            'vNo' => $vNo,
            'txn_date' => CommonHelper::dateFormatter($date),
            'txnType' => $voucherType,
            'module' => $module,
            'type' => $type,
            'narration' => $narration,
            'fyear_id' => $financialYearId,
            'branch_id' => $branchId,
            'created_id' => $userId,
            'updated_id' => $updatedId,
            'approved_id' => $approvedId,
        ]);
    }

    public static function voucherUpdateEntry(
        $txnNo,$vNo,$date,$voucherType,$module,$type,
        $narration,$financialYearId,$branchId,
        $userId,$updatedId,$approvedId
    ){
        $voucherNo = VoucherNo::whereNull('deleted_at')
            ->where('txnNo',$txnNo)
            ->first();

        if(!$voucherNo){
            return VoucherNo::create([
                'txnNo' => $txnNo,
                'vNo' => $vNo,
                'txn_date' => CommonHelper::dateFormatter($date),
                'txnType' => $voucherType,
                'module' => $module,
                'type' => $type,
                'narration' => $narration,
                'fyear_id' => $financialYearId,
                'branch_id' => $branchId,
                'created_id' => $userId,
                'approved_id' => $approvedId,
            ]);
        }
        return VoucherNo::where('id',$voucherNo->id)->update([
            'vNo' => $vNo,
            'txn_date' => CommonHelper::dateFormatter($date),
            'txnType' => $voucherType,
            'module' => $module,
            'type' => $type,
            'narration' => $narration,
            'updated_id' => $updatedId,
            'approved_id' => $approvedId,
        ]);
    }


}
