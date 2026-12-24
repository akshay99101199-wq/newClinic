<?php

namespace App\Http\Controllers\Admin\HRM;

use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\CompanyService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{
    protected $companyServices;

    public function __construct(CompanyService $companyServices)
    {
        $this->companyServices = $companyServices;
    }
    public function companyStoreUpdate(Request $post){
        $actionType = $post->actionType;
        switch($actionType){
            case "InsertCompany":
                try{
                    if (!Auth::user()->hasPermission('Company', ['create', 'edit'])) {
                        abort(403);
                    }
                    $rules = array(
                        "reg_date" => "required|date_format:d-m-Y",
                        "reg_no" => "required",
                        "company_name" => "required",
                        "email_id" => "required|email",
                        "mobile"  => "required|digits:10",
                        "pan_no" => "required",
                        "gst_no" => "required",
                        "address" => "required",
                        "status" => "required|in:Active,Closed"
                    );

                    $validator = Validator::make($post->all(),$rules);
                    if($validator->fails()){
                        return response()->json(['status' => "failed",'errors' => $validator->errors()]);
                    }

                    $data = $this->companyServices->companyStoreUpdate($post);
                    $msg = $post->company_id ? "Record Updated Successfull...!" : "Record Created Successfull...!";
                    if($data == true){
                        return ResponseHelper::success($msg);
                    }else{
                        return ResponseHelper::failed("Some Technical Issue");
                    }

                }catch(Exception $e){
                    return ResponseHelper::failed($e->getMessage(),$e->getLine());
                }
            break;
            case "companyEdit":
                try{
                    if (!Auth::user()->hasPermission('Company','edit')) {
                        abort(403);
                    }
                    $rules = array(
                        "id" => "required|exists:companies,id",
                    );

                    $validator = Validator::make($post->all(),$rules);
                    if($validator->fails()){
                        return response()->json(['status' => "failed",'errors' => $validator->errors()]);
                    }

                    $data = $this->companyServices->companyEdit($post);
                    if($data == true){
                        return ResponseHelper::success('Data Feteched Successfully...!',$data);
                    }else{
                        return ResponseHelper::failed("Some Technical Issue");
                    }

                }catch(Exception $e){
                    return ResponseHelper::failed($e->getMessage(),$e->getLine());
                }
            break;
            case "toggleSavingPlanStatus":
                try{
                    if (!Auth::user()->hasPermission('Company','edit')) {
                        abort(403);
                    }
                    $rules = array(
                        "id" => "required|exists:companies,id",
                        "status" => "required|in:active,inactive"
                    );
                    $validator = Validator::make($post->all(),$rules);
                    if($validator->fails()){
                        return response()->json(['status' => "failed",'errors' => $validator->errors()]);
                    }

                    $data = $this->companyServices->toggleSavingPlanStatus($post);
                    $msg = "Record Updated Successfull...!";
                    if($data == true){
                        return ResponseHelper::success($msg);
                    }else{
                        return ResponseHelper::failed("Some Technical Issue");
                    }
                }catch(Exception $e){
                     return ResponseHelper::failed($e->getMessage(),$e->getLine());
                }
            break;
            case "companyView":
                try{
                    if (!Auth::user()->hasPermission('Company','read')) {
                        abort(403);
                    }
                    $rules = array(
                        "id" => "required|exists:companies,id",
                    );

                    $validator = Validator::make($post->all(),$rules);
                    if($validator->fails()){
                        return response()->json(['status' => "failed",'errors' => $validator->errors()]);
                    }

                    $data = $this->companyServices->companyEdit($post);
                    if($data == true){
                        return ResponseHelper::success('Data Feteched Successfully...!',$data);
                    }else{
                        return ResponseHelper::failed("Some Technical Issue");
                    }

                }catch(Exception $e){
                    return ResponseHelper::failed($e->getMessage(),$e->getLine());
                }
            break;
        }

    }
}
