<?php

namespace App\Http\Controllers\Admin\HRM;

use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employee\EmployeeRequest;
use App\Models\City;
use App\Models\Company;
use App\Models\Country;
use App\Models\Department;
use App\Models\Role;
use App\Models\State;
use App\Services\EmployeeService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class EmployeeController extends Controller
{
    protected $service;
    public function __construct(EmployeeService $service)
    {
        $this->service = $service;
    }

    public function employeeUpdateOrCreate(EmployeeRequest $post){
        $actionType = $post->actionType;
        switch($actionType){
            case 'InsertEmployee':
                try{
                    $data = $post->validated();
                    Log::info('Ledger Request Debug', [
                        'all_data' => $post->all(),
                        'validated_data' => $data,
                    ]);

                    $data = $this->service->employeeUpdateOrCreate($post);
                    $msg = $post->id ? "Record Updated Successfull...!" : "Record Created Successfull...!";
                    if($data == true){
                        return ResponseHelper::success($msg);
                    }else{
                        return ResponseHelper::failed("Some Technical Issue");
                    }

                }catch(Exception $e){
                    return ResponseHelper::failed($e->getMessage(),$e->getLine());
                }
            break;
            // case 'editEmployee':
            //     // dd($post->all());
            //     try{
            //         $data = $post->validated();
            //         Log::info('Ledger Request Debug', [
            //             'all_data' => $post->all(),
            //             'validated_data' => $data,
            //         ]);

                    
            //     }catch(Exception $e){
            //         return ResponseHelper::failed($e->getMessage(),$e->getLine());
            //     }
            // break;
            default :
                return view('errors::404');
        }
    }
}
