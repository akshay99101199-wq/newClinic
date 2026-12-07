<?php

namespace App\Services;

use App\interface\EmployeeInterface;

class EmployeeService
{
    protected $interface;
    public function __construct(EmployeeInterface $interface)
    {
        $this->interface = $interface;
    }

    public function employeeUpdateOrCreate($post){
        return $this->interface->employeeUpdateOrCreate($post);
    }

    public function editEmployee($post){
        return $this->interface->editEmployee($post);
    }
}

