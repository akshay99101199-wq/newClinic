<?php

namespace App\Repo;

use App\Contracts\LabTestCategoryInterface;
use App\Models\LabCategory;
use App\Models\LabTest;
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

    public function testCategoriesDelete($post){
        $data = LabCategory::find($post->id);
        if(!$data) return throw new Exception("Record Not Found");
        $test = LabTest::where('category_id',$data->id)->whereNull('deleted_at')->exists();
        if(!$test){
            $data->delete();
            return true;
        }else{
            return throw new Exception("Category Has Test You Can\t Delete it.");
        }
    }
}
