<?php

namespace App\Services;

use App\interface\CompanyInterface;

class CompanyService
{
    public $companyInterface;
    public function __construct(CompanyInterface $companyInterface)
    {
        $this->companyInterface = $companyInterface;
    }

    public function companyStoreUpdate($post){
        return $this->companyInterface->companyStoreUpdate($post);
    }
}
