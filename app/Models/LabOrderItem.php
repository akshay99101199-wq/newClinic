<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabOrderItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'lab_order_id', 'test_id', 'price', 'sample_id',
        'collected_at', 'collected_by', 'item_status',
        'rejection_reason', 'is_outsourced', 'outsourced_lab_name'
    ];

    protected $casts = [
        'collected_at' => 'datetime',
        'is_outsourced' => 'boolean',
    ];

    public function order()
    {
        return $this->belongsTo(LabOrder::class, 'lab_order_id');
    }

    public function test()
    {
        return $this->belongsTo(LabTest::class, 'test_id');
    }

    public function results()
    {
        return $this->hasMany(LabResult::class, 'lab_order_item_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collected_by');
    }
    public function processedBy()
{
    return $this->belongsTo(User::class, 'processed_by');
}
}
