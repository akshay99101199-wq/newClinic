<?php

namespace App\DTOs;

use Carbon\Carbon;

class FinancialYearDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $fy_name,
        public readonly string $start_date,
        public readonly string $end_date,
        public readonly string $audit_performed,
        public readonly string $status
    ) {}

    public static function fromArray(array $data): self
    {
        $fyName = Carbon::parse($data['start_date'])->format('Y'). '-'. Carbon::parse($data['end_date'])->format('y');

        return new self(
            id: $data['id'] ?? null,
            fy_name: $fyName,
            start_date: $data['start_date'],
            end_date: $data['end_date'],
            audit_performed: $data['audit_performed'],
            status: $data['status']
        );
    }

    public function toArray(): array
    {
        return [
            'fy_name' => $this->fy_name,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'audit_performed' => $this->audit_performed,
            'status' => $this->status,
        ];
    }
}