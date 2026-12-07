<?php

namespace App\Http\Controllers\Admin\Customer;

use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerRequest;
use App\Service\OpdCustomerService;
use Exception;

class OpdAppointmentController extends Controller
{
    protected $service;
    public function __contruct(OpdCustomerService $service)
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
                }catch(Exception $e){
                    return ResponseHelper::failed($e->getMessage());
                }
            break;
        }
    }
}
