<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VoucherDetail extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'vouchar_no',
        'txnNo',
        'vou_Id',
        'group_code',
        'ledger_code',
        'txn_type',
        'debit_amt',
        'credit_amt',
        'fyear_Id',
        'created_Id',
        'updated_Id',
        'approved_Id',
        'branch_id',
    ];

    public function getUpdatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    public function getCreatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    protected $dates = ['deleted_at'];
}
