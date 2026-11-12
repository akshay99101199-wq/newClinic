<?php

namespace App\DTOs;

class GroupMasterDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $group_type,
        public readonly string $group_name,
        public readonly string $group_code,
        public readonly string $group_nature,
        public readonly string $status,
        public readonly string $can_change,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: isset($data['group_id']) ? (int) $data['group_id'] : null,
            group_type: $data['group_type'],
            group_name: $data['group_name'],
            group_code: $data['group_code'] ?? '',
            group_nature: $data['group_nature'],
            status: $data['status'] ?? '1',
            can_change: $data['can_change'] ?? 'Yes',
        );
    }

    public function toArray(): array
    {
        return [
            'group_type'   => $this->group_type,
            'group_name'   => $this->group_name,
            'group_code'   => $this->group_code,
            'group_nature' => $this->group_nature,
            'status'       => $this->status,
            'can_change'   => $this->can_change,
        ];
    }
}