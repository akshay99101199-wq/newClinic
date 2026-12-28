<?php

namespace App\Services;

use App\Contracts\LabTestCategoryInterface;

class LabTestCategoryService
{
    protected $interface;
    public function __construct(LabTestCategoryInterface $interface)
    {
        return $this->interface = $interface;
    }

    public function testCategoriesUpdateOrCreate($post){
        return $this->interface->testCategoriesUpdateOrCreate($post);
    }

    public function testCategoriesDelete($post){
        return $this->interface->testCategoriesDelete($post);
    }
}
