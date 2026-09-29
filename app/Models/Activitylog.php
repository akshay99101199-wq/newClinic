<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activitylog extends Model
{
    protected $table = 'activitylogs';

    protected $fillable = ['userId','ipAddress','userAgent','geoLocation','url','parameters'];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }
}
