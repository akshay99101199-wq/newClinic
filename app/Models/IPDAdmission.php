<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IPDAdmission extends Model
{
    use SoftDeletes;

    protected $table = 'ipd_admissions';

    protected $fillable = [
        'admission_no',
        'patient_id',
        'doctor_id',
        'branch_id',
        'admission_date',
        'discharge_date',
        'status',
        'admission_note',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}