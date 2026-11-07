<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupMaster extends Model
{
    protected $fillable = [
        'serialNo',
        'group_name',
        'group_code',
        'group_type',
        'group_nature',
        'can_change',
        'status',
        'updateBy',
        'created_at',
        'updated_at',
    ];
}
