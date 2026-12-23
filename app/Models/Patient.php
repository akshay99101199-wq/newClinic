<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'token_id',
        'txnNo',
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
        "old_diseases",
        "uhid"
    ];
    protected $dates = ['deleted_at'];

    public function getUpdatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    public function getCreatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    public function doctors()
    {
        return $this->belongsTo(User::class,'doctor_id','id');
    }

    public function patients()
    {
        return $this->belongsTo(User::class,'patient_id','id');
    }
    public function ipdAdmissions()
    {
        return $this->hasMany(IPDAdmission::class, 'patient_id');
    }
}
