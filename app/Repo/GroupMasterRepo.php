<?php

namespace App\Repo;
use App\Contracts\GroupRepositoryInterface;
use App\DTOs\GroupMasterDTO;
use App\Models\GroupMaster;

class GroupMasterRepo implements GroupRepositoryInterface
{

    public function save(GroupMasterDTO $dto): GroupMaster
    {
        if ($dto->id !== null) {
            $group = GroupMaster::findOrFail($dto->id);
            $group->update($dto->toArray());

            return $group->refresh();
        }

        return GroupMaster::create($dto->toArray());
    }
}
