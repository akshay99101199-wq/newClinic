<?php

namespace App\Services;

use App\Contracts\GroupRepositoryInterface;
use App\DTOs\GroupMasterDTO;
use App\Models\GroupMaster;
use App\Models\LedgerMaster;

class GroupService
{
    public function __construct(
        protected GroupRepositoryInterface $repository
    ) {}

    public function save(GroupMasterDTO $dto): GroupMaster
    {
        $data = [
            'group_type'   => $dto->group_type,
            'group_name'   => ucwords($dto->group_name),
            'group_nature' => $dto->group_nature,
            'status'       => $dto->status,
            'can_change'   => $dto->can_change,
            'updateBy'     => session('userId'),
        ];

        if ($dto->id) {
            $group = GroupMaster::findOrFail($dto->id);
            $group->update($data);

            return $group->refresh();
        }

        $data['serialNo'] = 'Group' . time();
        $data['group_code'] = $this->groupCodeGenerate($dto->group_type);

        return GroupMaster::create($data);
    }

    private function groupCodeGenerate(string $groupType): string
    {
        $prefix = [
            'Asset'     => 'AST',
            'Liability' => 'LIB',
            'Capital'   => 'CAP',
            'Trading'   => 'TRD',
            'Expenses'  => 'EXP',
            'Income'    => 'INC',
        ];

        $firstletter = $prefix[$groupType] ?? null;

        if (!$firstletter) {
            throw new \InvalidArgumentException('Invalid Group Type');
        }

        $lastGroup = GroupMaster::where('group_type', $groupType)
            ->where('group_code', 'LIKE', $firstletter . '%')
            ->orderByRaw('CAST(SUBSTRING(group_code, 4) AS UNSIGNED) DESC')
            ->first();

        $lastCodeNumber = $lastGroup ? ((int) substr($lastGroup->group_code, 3)) + 1 : 1;
        return $firstletter . str_pad($lastCodeNumber, 3, '0', STR_PAD_LEFT);
    }

    public function editGroupMaster(int $id){
        $group = GroupMaster::findOrfail($id);
        return $group;
    }

    public function deleteGroupMaster(int $id): GroupMaster
    {
        return $this->repository->deleteGroupMaster($id);
    }
}
