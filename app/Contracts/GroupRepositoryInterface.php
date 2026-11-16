<?php

namespace App\Contracts;
use App\DTOs\GroupMasterDTO;
use App\Models\GroupMaster;

interface GroupRepositoryInterface
{
    public function save(GroupMasterDTO $dto): GroupMaster;
    public function editGroupMaster(int $id): ?GroupMaster;
    public function deleteGroupMaster(int $id): ?GroupMaster; 
}
