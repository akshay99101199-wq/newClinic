<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    public function states(){
        return $this->belongsTo(State::class,'state_id','id');
    }

    public function employees(){
        return $this->hasMany(User::class, 'citiesId', 'id');
    }
}
