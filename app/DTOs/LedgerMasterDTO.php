<?php

namespace App\DTOs;

class LedgerMasterDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $group_code,
        public readonly string $ledger_name,
        public readonly string $openingAmount,
        public readonly string $nature,
        public readonly string $legderStatus,
        public readonly string $can_change,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: isset($data['id']) ? (int) $data['id'] : null,
            group_code: $data['group_code'],
            ledger_name: $data['ledger_name'],
            openingAmount: $data['openingAmount'] ?? '',
            nature: $data['nature'],
            legderStatus: $data['legderStatus'] ?? '1',
            can_change: $data['can_change'] ?? 'Yes',
        );
    }

    public function toArray(): array
    {
        return [
            'group_code'   => $this->group_code,
            'ledger_name'   => $this->ledger_name,
            'openingAmount'   => $this->openingAmount,
            'nature' => $this->nature,
            'legderStatus'       => $this->legderStatus,
            'can_change'   => $this->can_change,
        ];
    }
}
