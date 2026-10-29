<?php

namespace App\Http\Controllers;

use App\Helper\ResponseHelper;
use App\Services\DepartmentService;
use Exception;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    protected $service;
    public function __construct(DepartmentService $service)
    {
        $this->service = $service;
    }

    public function departmentUpdateCreate(Request $post){
        dd($post->all());
        $actionType = $post->type;
        switch($actionType){
            case 'InsertDepartment':
                try{
                    $rules = array(
                        // "name"
                    );
                }catch(Exception $e){
                    return ResponseHelper::failed($e->getLine());
                }
            break;
        }
    }
}
