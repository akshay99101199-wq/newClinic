<?php

namespace App\Contracts;

interface LabTestCategoryInterface
{
    public function testCategoriesUpdateOrCreate($post);
    public function testCategoriesDelete($post);
}
