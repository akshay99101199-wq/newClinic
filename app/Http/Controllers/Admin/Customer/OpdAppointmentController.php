<?php

namespace App\Http\Controllers\Admin\Customer;

use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerRequest;
use App\Services\OpdCustomerService;
use Exception;

class OpdAppointmentController extends Controller
{
    protected $service;
    public function __construct(OpdCustomerService $service)
    {
        $this->service = $service;
    }
    public function opdAppointments(CustomerRequest $post)
    {
        $actionType = $post->actionType;
        switch($actionType){
            case "patientInsertUpdate":
                try{
                    $data = $this->service->patientInsertUpdate($post);
                    if($data){
                        return ResponseHelper::success("Data Patient Record Insert");
                    }else{
                        return ResponseHelper::failed("Some Technical Error");
                    }
                }catch(Exception $e){
                    return ResponseHelper::failed($e->getMessage());
                }
            break;
            // case 'deleteCustomer':
            //     try{
            //         $data = $this->service->deleteCustomer($post);
            //         if($data){
            //             return ResponseHelper::success("Data Patient Record Insert");
            //         }else{
            //             return ResponseHelper::failed("Some Technical Error");
            //         }
            //     }catch(Exception $e){
            //         return ResponseHelper::failed($e->getMessage());
            //     }
            // break;
            case 'getCustomerData':
                try{
                    $data = $this->service->getCustomerData($post);
                    if($data){
                        return ResponseHelper::success("Patient Record Fetched Successfully...!",$data);
                    }else{
                        return ResponseHelper::failed("Some Technical Error");
                    }
                }catch(Exception $e){
                    return ResponseHelper::failed($e->getMessage());
                }
            break;
        }
    }
}
