<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LedgerMaster extends Model
{
    // use SoftDeletes;
    protected $fillable = [
        'serialNo',
        'group_code',
        'ledger_code',
        'ledger_name',
        'group_id',
        'reference_id',
        'rd_sch_id',
        'form_name',
        'opening_amount',
        'ledger_type',
        'status',
        'can_change',
        'created_id',
        'updated_id',
        'approved_id',
        'deleted_id',
        'created_at',
        'updated_at'
    ];

    protected $dates = ['deleted_at'];

    public function getUpdatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    public function getCreatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }
}
