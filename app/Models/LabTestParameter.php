<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabTestParameter extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'test_id',
        'parameter_name',
        'group_name', // Updated
        'unit',
        'input_type',
        'dropdown_options',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'dropdown_options' => 'array',
        'status' => 'boolean',
    ];

    public function test()
    {
        return $this->belongsTo(LabTest::class, 'test_id');
    }

    public function referenceRanges()
    {
        return $this->hasMany(LabReferenceRange::class, 'parameter_id');
    }
}
