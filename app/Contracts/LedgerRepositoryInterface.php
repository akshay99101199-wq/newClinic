<?php

namespace App\Contracts;

use App\DTOs\LedgerMasterDTO;
use App\Models\LedgerMaster;

interface LedgerRepositoryInterface
{
    public function save(LedgerMasterDTO $dto): LedgerMaster;
    public function editLegders(int $id):?LedgerMaster;
    public function deleteLedgers(int $id):?LedgerMaster;
}
