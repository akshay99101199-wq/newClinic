<?php

namespace App\Contracts;

use App\DTOs\FinancialYearDTO;
use App\Models\FinancialYear;

interface FinancialYearRepositoryInterface
{
    public function save(FinancialYearDTO $dto): FinancialYear;
    public function findById(int $id): ?FinancialYear;
    public function hasLedger(int $id): bool;
    public function existsDateConflict(
        string $startDate,
        string $endDate,
        ?int $excludeId = null
    ): bool;
}
