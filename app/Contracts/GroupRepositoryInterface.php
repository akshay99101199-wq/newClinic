<?php

namespace App\Contracts;
use App\DTOs\GroupMasterDTO;
use App\Models\GroupMaster;

interface GroupRepositoryInterface
{
    public function save(GroupMasterDTO $dto): GroupMaster;
}
