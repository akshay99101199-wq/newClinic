<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabTest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'test_name', 'short_code', 'price',
        'sample_type', 'tat_hours', 'is_package', 'status'
    ];

    protected $casts = [
        'is_package' => 'boolean',
        'status' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(LabCategory::class, 'category_id');
    }

    public function parameters()
    {
        return $this->hasMany(LabTestParameter::class, 'test_id')->orderBy('sort_order');
    }

    public function packageTests()
    {
        return $this->belongsToMany(LabTest::class, 'lab_package_tests', 'package_id', 'test_id');
    }
}
