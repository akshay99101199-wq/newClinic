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
        'last_name',
        'joining_date',
        'date_of_birth',
        'relation',
        'mobile',
        'email',
        'email_verified_at',
        'password',
        'role_id',
        'parent_id',
        'clinic_id',
        'department',
        'blood_group',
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
        'country',
        'eng_first',
        'relation_first',
        'relation_first_name',
        'emg_scnd_number',
        'emg_scd_relation',
        'emg_scnd_name',
        'bank',
        'ifsc',
        'passwordold',
        'otpdate',
        'otpresend',
        'otpverify',
        'otp_expire',
        'branchId',
        'branch',
        'relation',
        'father_name',
        'created_by',
        'age'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public $with = ['role', 'clinic','patients'];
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

    public function patients()
    {
        return $this->hasMany(Patient::class,'patient_id','id');
    }

    public function doctors()
    {
        return $this->hasMany(User::class,'doctor_id','id');
    }

    public function assignPermissions()
    {
        return $this->belongsToMany(
            AssignPerimission::class,
            'user_permissions',      
            'user_id',               
            'assign_perimission_id'  
        );
    }

    public function hasPermission($moduleName, $actions = null)
    {
        if ($this->id == 1) {
            return true;
        }

        $modules = (array) $moduleName;
        $query = $this->assignPermissions();
        if ($actions === null) {
            return $query->whereIn('module_name', $modules)->exists();
        }

        $permissionNames = [];
        foreach ($modules as $module) {
            foreach ((array) $actions as $action) {
                $permissionNames[] = $module . '.' . $action;
            }
        }

        return $query->whereIn('module_name', $permissionNames)->exists();
    }

}
