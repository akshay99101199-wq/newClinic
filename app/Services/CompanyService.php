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
    public function companyEdit($post){
        return $this->companyInterface->companyEdit($post);
    }

    public function toggleSavingPlanStatus($post){
        return $this->companyInterface->toggleSavingPlanStatus($post);
    }
}
