<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabReferenceRange extends Model
{
    protected $fillable = [
        'parameter_id', 'gender', 'min_age_days', 'max_age_days',
        'min_value', 'max_value', 'text_range'
    ];

    public function parameter()
    {
        return $this->belongsTo(LabTestParameter::class, 'parameter_id');
    }
}
