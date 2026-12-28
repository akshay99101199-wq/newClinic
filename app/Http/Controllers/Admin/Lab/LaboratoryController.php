<?php

namespace App\Http\Controllers\Admin\Lab;

use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\LabTestCategoryService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LaboratoryController extends Controller
{
    protected $service;
    public function __construct(LabTestCategoryService $service)
    {
        $this->service = $service;
    }

    public function allLabesData(Request $post){
        $actionType = $post->actionType;
        switch ($actionType) {
            case "testCategoryInsertUpdate":
                try {
                    $validator = Validator::make($post->all(),self::validationForm($post));
                    if ($validator->fails()) {
                        return ResponseHelper::failed($validator->errors()->first());
                    }
                    $data = $this->service->testCategoriesUpdateOrCreate($post); 
                    $msg = $post->category_id ? "Category Updated Successfull...!" : "Category Created Successfull...!";
                    if($data){
                        return ResponseHelper::success($msg);
                    }else{
                        return ResponseHelper::failed("Unable to save test category");
                    }
                } catch (Exception $e) {
                    return ResponseHelper::failed($e->getMessage());
                }
                break;

            default:
                return ResponseHelper::failed("Page Not Found");
        }
    }

    public function validationForm($post){
        switch ($post->actionType) {
            case "testCategoryInsertUpdate":
                $categoryId = $post->category_id;
                return array(
                    'category_id' => 'nullable|exists:lab_categories,id',
                    'testcategory' => 'required|string|unique:lab_categories,name,' . ($categoryId ?? 'NULL'),
                    'test_slug' => 'required|string|unique:lab_categories,slug,' . ($categoryId ?? 'NULL'),
                    'status' => 'required|in:1,0',
                );
            break;
            case 'testCategory':
                return array('id' => 'required|exists:lab_categories,id');
            break;

            default:
                return [];
        }
    }

    public function labDelete(Request $post){
        switch ($post->actionType) {
            case "testCategory":
                try {
                    $validator = Validator::make($post->all(),self::validationForm($post));
                    if ($validator->fails()) {
                        return ResponseHelper::failed($validator->errors()->first());
                    }
                    $data = $this->service->testCategoriesDelete($post); 
                    $msg = "Record Deleted Successfull...!";
                    if($data){
                        return ResponseHelper::success($msg);
                    }else{
                        return ResponseHelper::failed("Unable to save test category");
                    }
                } catch (Exception $e) {
                    return ResponseHelper::failed($e->getMessage());
                }
            default:
                return [];
        }
    }
}
