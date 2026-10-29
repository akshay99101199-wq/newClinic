<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
       public static function allgetStates(){
        return self::get();
    }

    public function country(){
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function city(){
        return $this->hasMany(City::class,'state_id','id');
    }

    public function employees(){
        return $this->hasMany(User::class, 'statesId', 'id');
    }
}
