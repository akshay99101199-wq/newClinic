<?php

namespace App\Repo;

use App\Contracts\LedgerRepositoryInterface;
use App\Models\LedgerMaster;
use App\DTOs\LedgerMasterDTO;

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
}
