<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignPerimission extends Model
{
    protected $fillable = [
        'user_id',
        'user_detail_id',
        'can_add',
        'can_edit',
        'can_delete',
        'can_view',
        'created_at',
        'updated_at',
    ];
    public function users(){
        return $this->belongsTo(User::class);
    }
}
