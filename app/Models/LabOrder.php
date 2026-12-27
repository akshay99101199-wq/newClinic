<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_no',
        'patient_id',
        'opd_id',
        'referred_by_doctor_id',
        'received_at', // Updated
        'reported_at', // Updated
        'total_amount',
        'discount',
        'net_amount',
        'paid_amount',
        'payment_status',
        'order_status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'reported_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function opd()
    {
        return $this->belongsTo(Patient::class);
    }

    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referred_by_doctor_id');
    }

    public function items()
    {
        return $this->hasMany(LabOrderItem::class, 'lab_order_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function branch()
{
    return $this->belongsTo(Company::class, 'branch_id');
}

public function labBranch()
{
    return $this->belongsTo(Company::class, 'lab_branch_id');
}
}
