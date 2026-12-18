<?php

namespace App\Services;

use App\Contracts\OpdCustomerRepositoryInterface;

class OpdCustomerService
{
    protected $interface;
    public function __construct(OpdCustomerRepositoryInterface $interface)
    {
        return $this->interface = $interface;
    }

    public function patientInsertUpdate($post){
        return $this->interface->patientInsertUpdate($post);
    }

    // public function deleteCustomer($post){
    //     return $this->interface->deleteCustomer($post);
    // }

    public function getCustomerData($post){
        return $this->interface->getCustomerData($post);
    }
}
