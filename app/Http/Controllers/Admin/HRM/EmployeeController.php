<?php

namespace App\Http\Controllers\Admin\HRM;

use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\EmployeeService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    protected $service;
    public function __construct(EmployeeService $service)
    {
        $this->service = $service;
    }

    public function employeeUpdateOrCreate(Request $post){
        $actionType = $post->actionType;
        switch($actionType){
            case 'InsertEmployee':

                try{

                    $rules = [
                        'image-sign' => 'nullable|image|max:2048',
                        'first_name' => 'required|string',
                        'last_name' => 'nullable|string',
                        'email' => 'required|email|unique:users,email',
                        'mobile' => 'required|digits:10',
                        'relation' => "required|string",
                        'father_name' => "required|string",
                        // 'emp_code' => 'required|unique:users,emp_code',

                        'date_of_birth' => 'required|date_format:d-m-Y',
                        'gender' => 'required|in:Male,Female,Other',
                        'branchId' => 'required|exists:companies,id',
                        'joining_date' => 'required|date_format:d-m-Y',
                        'department' => 'required|string',
                        'designation' => 'required',
                        'blood_group' => 'required|string',

                        'about' => 'nullable|string',
                        'address' => 'required|string',
                        'country' => 'required',
                        'state' => 'required',
                        'city' => 'required',
                        'pincode' => 'required|digits:6',

                        'eng_first' => 'nullable|string',
                        'relation_first' => 'nullable|string',
                        'relation_first_name' => 'nullable|string',
                        'emg_scnd_number' => 'nullable|string',
                        'emg_scd_relation' => 'nullable|string',
                        'emg_scnd_name' => 'nullable|string',

                        'bank_name' => 'nullable|string',
                        'account' => 'nullable|string',
                        'ifsc' => 'nullable|string',
                        'branch' => 'nullable|string',

                        'password' => 'required|min:6|max:8',
                        'confirm_password' => 'required|same:password',
                        'aadhar_no' => 'required|unique:users,aadharcard',
                        'pan_no' => 'required|unique:users,pancard',
                    ];

                    $validator = Validator::make($post->all(), $rules);

                    if ($validator->fails()) {
                        return response()->json([
                            'status' => 'failed',
                            'errors' => $validator->errors(),
                        ], 422);
                    }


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
            default :
                return view('errors::404');
        }
    }
}
