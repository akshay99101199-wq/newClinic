<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IPDPatient extends Model
{
    use SoftDeletes;

    protected $table = 'ipd_patients';

    protected $fillable = [
        'patient_code',
        'name',
        'gender',
        'date_of_birth',
        'age',
        'blood_group',
        'mobile',
        'alternate_mobile',
        'email',
        'address',
        'city',
        'state',
        'pincode',
        'emergency_contact_name',
        'emergency_contact_mobile',
        'emergency_contact_relation',
        'branch_id',
        'medical_history',
        'status',
    ];

    public function admissions()
    {
        return $this->hasMany(IPDAdmission::class, 'patient_id');
    }
}