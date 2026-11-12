<?php

namespace App\Services;

use App\Contracts\GroupRepositoryInterface;
use App\DTOs\GroupMasterDTO;
use App\Models\GroupMaster;

class GroupService
{
    public function __construct(
        protected GroupRepositoryInterface $repository
    ) {}

    public function save(GroupMasterDTO $dto): GroupMaster
    {
        if ($dto->id !== null) {

            // Update: Existing group_code maintain rahega
            $group = GroupMaster::findOrFail($dto->id);

            $data = [
                'group_type'   => $dto->group_type,
                'group_name'   => ucwords($dto->group_name),
                'group_nature' => $dto->group_nature,
                'status'       => $dto->status,
                'can_change'   => $dto->can_change,
                'updateBy'     => session('userId'),
            ];

            $group->update($data);

            return $group->refresh();
        }

        // Insert: New group_code generate hoga
        $data = [
            'serialNo'     => 'Group' . time(),
            'group_type'   => $dto->group_type,
            'group_name'   => ucwords($dto->group_name),
            'group_code'   => $this->groupCodeGenerate($dto->group_type),
            'group_nature' => $dto->group_nature,
            'status'       => $dto->status,
            'can_change'   => $dto->can_change,
            'updateBy'     => session('userId'),
        ];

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

        $lastCodeNumber = $lastGroup
            ? ((int) substr($lastGroup->group_code, 3)) + 1
            : 1;

        return $firstletter . str_pad($lastCodeNumber, 3, '0', STR_PAD_LEFT);
    }
}