<?php

namespace App\interface;

interface EmployeeInterface
{
    public function employeeUpdateOrCreate($post);
    public function editEmployee($post);
}
