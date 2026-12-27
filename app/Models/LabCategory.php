<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabCategory extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'slug', 'status', 'sort_order'];

    public function tests()
    {
        return $this->hasMany(LabTest::class, 'category_id');
    }

    public function getUpdatedAtAttribute($value)
    {
        return date('d M y - h:i A', strtotime($value));
    }

    public function getCreatedAtAttribute($value)
    {
        return date('d M y - h:i A', strtotime($value));
    }
}
