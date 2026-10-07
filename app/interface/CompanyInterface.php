<?php

namespace App\interface;
interface CompanyInterface
{
    public function companyStoreUpdate($post);
    public function companyEdit($post);
    public function toggleSavingPlanStatus($post);
}
