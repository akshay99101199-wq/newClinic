<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voucher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vouchar_no',
        'txnNo',
        'txn_date',
        'debit_amt',
        'credit_amt',
        'narration',
        'branchId',
        'fyear_Id',
        'created_Id',
        'updated_Id',
        'approved_Id',
        'branch_id',
    ];
}
