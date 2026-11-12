<?php

namespace App\Services;

use App\Contracts\FinancialYearRepositoryInterface;
use App\DTOs\FinancialYearDTO;
use App\DTOs\GroupMasterDTO;
use App\Helper\ResponseHelper;
use App\Models\FinancialYear;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FinancialYearService
{
    public function __construct(
        protected FinancialYearRepositoryInterface $repository
    ) {}

    public function saveFinancialYear(FinancialYearDTO $dto): array
    {
        return DB::transaction(function () use ($dto) {
            // Update existing financial year
            if ($dto->id !== null) {
                $existingFy = $this->repository->findById($dto->id);
                if (!$existingFy) {
                    return [
                        'statucCode' => "0x0202",
                        'status' => "FAILURE",
                        'messages' => 'Financial Year not found'
                    ];
                }

                $ledgerExists = $this->repository->hasLedger($dto->id);
                // Check date changes
                $datesChanged = $existingFy->start_date != $dto->start_date || $existingFy->end_date != $dto->end_date;
                if ($ledgerExists && $datesChanged) {
                    return [
                        'statucCode' => "0x0202",
                        'status' => "FAILURE",
                        'messages' => 'Financial Year dates cannot be changed because ledger entries exist.'
                    ];
                }

               $fyName = Carbon::parse($existingFy->start_date)->format('Y'). '-'. Carbon::parse($existingFy->end_date)->format('y');
                // If ledger exists, only update status and audit
                if ($ledgerExists) {
                    $this->repository->save(
                        new FinancialYearDTO(
                            id: $dto->id,
                            fy_name : $fyName,
                            start_date: $existingFy->start_date,
                            end_date: $existingFy->end_date,
                            audit_performed: $dto->audit_performed,
                            status: $dto->status
                        )
                    );
                    return ResponseHelper::success('Status and audit updated successfully.',$ledgerExists);
                }

                // Duplicate date validation
                if ($this->repository->existsDateConflict($dto->start_date,$dto->end_date,$dto->id)) {
                    return [
                        'statucCode' => "0x0202",
                        'status' => "FAILURE",
                        'messages' => 'Financial Year already exists.'
                    ];
                }

                $this->repository->save($dto);
                return [
                    'statucCode' => "0x0200",
                    'status' => "Success",
                    'messages' => 'Financial Year updated successfully.'
                ];
            }

            // Create new financial year
            if ($this->repository->existsDateConflict($dto->start_date,$dto->end_date)) {
                return [
                    'statucCode' => "0x0202",
                    'status' => "FAILURE",
                    'messages' => 'Financial Year already exists.'
                ];
            }

            $this->repository->save($dto);
            return [
                'statucCode' => "0x0200",
                'status' => "Success",
                'messages' => 'Financial Year created successfully.'
            ];
        });
    }

    public function toggleStatus(int $id, string $status)
    {
        $financialYear = FinancialYear::findOrFail($id);
        $financialYear->status = $status;
        return $financialYear->save();
    }

    public function editFinancialYear(int $id){
        $financialYear = FinancialYear::findOrfail($id);
        return $financialYear;
    }
}
