<?php

namespace App\Repo;

use App\Contracts\LedgerRepositoryInterface;
use App\DTOs\LedgerMasterDTO;
use App\Models\GerenalLedger;
use App\Models\LedgerMaster;

class LedgerRepo implements LedgerRepositoryInterface
{
    public function save(LedgerMasterDTO $dto) : LedgerMaster
    {
        if ($dto->id !== null) {
            $ledger = LedgerMaster::findOrFail($dto->id);
            $ledger->update($dto->toArray());
            return $ledger->refresh();
        }

        return LedgerMaster::create($dto->toArray());
    }

    public function editLegders(int $id): ?LedgerMaster
    {
        return LedgerMaster::find($id);
    }

    public function deleteLedgers(int $id): LedgerMaster
    {
        $ledger = LedgerMaster::findOrFail($id);
        $ledgerExists = GerenalLedger::where('legder_code', $ledger->ledger_code)
            ->exists();

        if ($ledgerExists) {
            throw new \InvalidArgumentException('This Ledger Has GL Entries. It Cannot Be Deleted.');
        }

        $ledger->delete();
        return $ledger;
    }
}
