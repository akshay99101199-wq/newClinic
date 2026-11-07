<?php

namespace App\Repo;

use App\Contracts\FinancialYearRepositoryInterface;
use App\DTOs\FinancialYearDTO;
use App\Models\FinancialYear;
use App\Models\GerenalLedger;
use Illuminate\Support\Carbon;

class FinancialYearRepo implements FinancialYearRepositoryInterface
{
    public function save(FinancialYearDTO $dto): FinancialYear
    {
        if ($dto->id !== null) {
            $financialYear = FinancialYear::findOrFail($dto->id);
            $financialYear->update($dto->toArray());
            return $financialYear->refresh();
        }

        return FinancialYear::create($dto->toArray());
    }

    public function findById(int $id): ?FinancialYear
    {
        return FinancialYear::find($id);
    }

    public function hasLedger(int $id): bool
    {
        return GerenalLedger::where('fyear_Id', $id)->exists();
    }

    public function existsDateConflict(string $startDate,string $endDate,?int $excludeId = null): bool 
    {
        return FinancialYear::where(function ($query) use ($startDate, $endDate) {
            $query->where('start_date', $startDate)
                ->orWhere('end_date', $endDate);
        })
        ->when($excludeId !== null, function ($query) use ($excludeId) {
            $query->where('id', '!=', $excludeId);
        })
        ->exists();
    }
}