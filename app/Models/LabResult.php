<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabResult extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'lab_order_item_id', 'parameter_id', 'result_value',
        'flag', 'is_abnormal', 'reference_range_snapshot',
        'remarks', 'entered_by', 'verified_by', 'verified_at'
    ];

    protected $casts = [
        'is_abnormal' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function orderItem()
    {
        return $this->belongsTo(LabOrderItem::class, 'lab_order_item_id');
    }

    public function parameter()
    {
        return $this->belongsTo(LabTestParameter::class, 'parameter_id');
    }

    public function enteredBy()
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
