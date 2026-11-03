<?php

namespace App\Contracts;

use App\DTOs\DepartmentDTO;
use App\Models\Department;

interface DepartmentRepositoryInterface
{
    public function save(DepartmentDTO $dto): Department;
}
