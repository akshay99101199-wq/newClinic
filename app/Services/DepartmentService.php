<?php

namespace App\Services;

use App\Contracts\DepartmentRepositoryInterface;
use App\DTOs\DepartmentDTO;
use App\Models\Department;
use Illuminate\Support\Facades\DB;

class DepartmentService
{
    public function __construct(
        protected DepartmentRepositoryInterface $repository
    ) {}

    public function saveDepartment(DepartmentDTO $dto): Department
    {
        return DB::transaction(function () use ($dto) {
            return $this->repository->save($dto);
        });
    }

    public function toggleStatus(int $id, string $status)
    {
        $department = Department::findOrFail($id);
        $department->status = $status;
        return $department->save();
    }

    public function editDepart(int $id){
        $depart = Department::findOrfail($id);
        return $depart;
    }
}
