<?php

namespace App\Repo;

use App\Contracts\DepartmentRepositoryInterface;
use App\DTOs\DepartmentDTO;
use App\Models\Department;

class DepartmentRepo implements DepartmentRepositoryInterface
{
    public function save(DepartmentDTO $dto): Department
    {
        if ($dto->id !== null) {
            $department = Department::findOrFail($dto->id);
            $department->update($dto->toArray());
            return $department->refresh();
        }

        return Department::create($dto->toArray());
    }
}

