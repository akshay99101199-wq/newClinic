<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable,SoftDeletes;

    protected $fillable = [
        'emp_code',
        'name',
        'mobile',
        'email',
        'email_verified_at',
        'password',
        'role_id',
        'parent_id',
        'clinic_id',
        'status',
        'address',
        'gender',
        'city',
        'state',
        'pincode',
        'pancard',
        'aadharcard',
        'pancardpic',
        'aadharcardpic',
        'aadharcardbackpic',
        'profile',
        'signature',
        'remark',
        'resetpwd',
        'account',
        'bank',
        'ifsc',
        'passwordold',
        'otpdate',
        'otpresend',
        'otpverify',
        'otp_expire',
        'branchId',
        'relation',
        'father_name'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public $with = ['role', 'clinic'];
    public $appends = ['rolename', 'clinicname'];

    public function getRolenameAttribute()
    {
        return $this->role?->name;
    }

    public function getClinicnameAttribute()
    {
        return $this->clinic?->company_name;
    }


    public function getUpdatedAtAttribute($value)
    {
        return date('d M y - h:i A', strtotime($value));
    }

    public function getCreatedAtAttribute($value)
    {
        return date('d M y - h:i A', strtotime($value));
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'otp_expire' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    public function clinic()
    {
        return $this->belongsTo(Company::class, 'clinic_id', 'id');
    }
}
