<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
       protected $table = 'countries';
    protected $primaryKey = 'id';

    public static function allgetCountries(){
        return self::get();
    }

    public function states(){
        return $this->hasMany(State::class, 'country_id', 'id');
    }

    public function employees(){
        return $this->hasMany(User::class, 'countriesId', 'id');
    }
}
