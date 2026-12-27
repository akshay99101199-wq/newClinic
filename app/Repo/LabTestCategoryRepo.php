<?php

namespace App\Repo;

use App\Contracts\LabTestCategoryInterface;
use App\Models\LabCategory;
use Exception;
use Throwable;

class LabTestCategoryRepo implements LabTestCategoryInterface
{
    public function testCategoriesUpdateOrCreate($post){
        try {
            $insert = [
                'name' => ucwords($post->testcategory),
                'slug' => $post->test_slug, 
                'status' => $post->status, 
            ];

            LabCategory::updateOrcreate(['id' => $post->category_id],$insert);
            return true;      
        } catch (Throwable $e) {
            throw new Exception($e->getMessage());
        }  
    }
}
