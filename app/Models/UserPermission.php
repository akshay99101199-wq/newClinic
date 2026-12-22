<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{
    protected $fillable = [
        'role_Id',
        'user_id',
        'assign_perimission_id',
        'created_at',
        'updated_at',
    ];

    public function permissions(){
        return $this->hasMany(AssignPerimission::class);
    }

    public function hasPermission($permissionId){
        return $this->permissions()->where('assign_permission_id', $permissionId)->exists();
    }

    public function getUpdatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }

    public function getCreatedAtAttribute($value){
        return date('d M y - h:i A', strtotime($value));
    }
}
