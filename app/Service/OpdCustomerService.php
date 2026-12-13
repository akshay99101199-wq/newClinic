<?php

namespace App\Service;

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
}
