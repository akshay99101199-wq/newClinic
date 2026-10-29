<?php

namespace App\Services;

use App\interface\DepartmentInterface;

class DepartmentService
{
    protected $interface;
    public function __construct(DepartmentInterface $interface)
    {
        $this->interface = $interface;
    }

    
}
