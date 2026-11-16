<?php

namespace App\Repo;
use App\Contracts\GroupRepositoryInterface;
use App\DTOs\GroupMasterDTO;
use App\Models\GroupMaster;
use App\Models\LedgerMaster;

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

    public function editGroupMaster(int $id): ?GroupMaster
    {
        return GroupMaster::find($id);
    }

    public function deleteGroupMaster(int $id): GroupMaster
    {
        $group = GroupMaster::findOrFail($id);
        $ledgerExists = LedgerMaster::where('group_code', $group->group_code)
            ->where('group_id', $group->id)
            ->exists();

        if ($ledgerExists) {
            throw new \InvalidArgumentException('This Group Has Ledger Entries. It Cannot Be Deleted.');
        }

        $group->delete();
        return $group;
    }
}
