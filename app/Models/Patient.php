<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'token_id',
        'appointment_date',
        'patient_id',
        'doctor_id',
        'branch_id',
        'medical_history',
        'status',
        'notes',
        'type',
        'visit_count',
        'fees',
        'gst_percentage',
        'gst_amount',
        'total_amount',
    ];
    protected $dates = ['deleted_at'];

    public function getUpdatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    public function getCreatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }
}
