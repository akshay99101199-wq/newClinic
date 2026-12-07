<?php

namespace App\Services;

use App\Contracts\LedgerRepositoryInterface;
use App\Models\LedgerMaster;
use App\DTOs\LedgerMasterDTO;

class LedgerMasterService
{
    public function __construct(
        protected LedgerRepositoryInterface $repository
    ){}

    public function save(LedgerMasterDTO $dto) : LedgerMaster
    {
        $data = [
            'group_code'   => $dto->group_code,
            'ledger_name'   => ucwords($dto->ledger_name),
            'openingAmount' => $dto->openingAmount,
            'nature'        => $dto->nature,
            'status'       => $dto->legderStatus,
            'can_change'   => $dto->can_change,
            'form_name' => ucwords($dto->ledger_name),
            'updateBy'     => session('userId'),
        ];

        if ($dto->id) {
            $ledger = LedgerMaster::findOrFail($dto->id);
            $ledger->update($data);

            return $ledger->refresh();
        }

        $data['serialNo'] = 'Ledger' . time();
        $data['ledger_code'] = $this->ledgerCodeGenerate();

        return LedgerMaster::create($data);
    }

    private function ledgerCodeGenerate(): string
    {
        $lastLedger = LedgerMaster::where('ledger_code', 'LIKE', 'LR%')
            ->orderByRaw('CAST(SUBSTRING(ledger_code, 3) AS UNSIGNED) DESC')
            ->first();

        $lastCodeNumber = $lastLedger
            ? ((int) substr($lastLedger->ledger_code, 2)) + 1
            : 1;

        return 'LR' . str_pad($lastCodeNumber, 3, '0', STR_PAD_LEFT);
    }

    public function editLegders(int $id)
    {
        return LedgerMaster::findOrfail($id);
    }

    public function deleteLedgers(int $id): LedgerMaster
    {
        return $this->repository->deleteLedgers($id);
    }


}
