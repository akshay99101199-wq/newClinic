<?php

namespace App\DTOs;

class DepartmentDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $department,
        public readonly ?string $description,
        public readonly string $status
    ){}

    public static function fromArray(array $data) : self
    {
        return new self(
            id : $data['id'] ?? null,
            department: trim($data['department']),
            description: $data['description'] ?? null,
            status: $data['status']
        );
    }

    public function toArray() : array
    {
        return [
            'department' => $this->department,
            'description' => $this->description,
            'status' => $this->status,
        ];
    }
}
