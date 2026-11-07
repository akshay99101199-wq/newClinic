<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GerenalLedger extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'txn_Date',
        'serialNo',
        'voucher_no',
        'vou_id',
        'member_type',
        'membership_no',
        'account_no',
        'account_name',
        'group_code',
        'legder_code',
        'reference_id',
        'form_name',
        'transcaion_type',
        'dr_amount',
        'cr_amount',
        'narration',
        'vouchar',
        'status',
        'fyear_Id',
        'created_Id',
        'updated_Id',
        'approved_Id',
        'branch_id',
    ];

    public function groups(){
        return $this->belongsTo(GroupMaster::class,'group_code','group_code');
    }

    public function ledgers(){
        return $this->belongsTo(LedgerMaster::class,'legder_code','ledger_code');
    }

    public function getUpdatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    public function getCreatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    protected $dates = ['deleted_at'];
}
