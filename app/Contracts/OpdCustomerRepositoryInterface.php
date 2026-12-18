<?php

namespace App\Contracts;

interface OpdCustomerRepositoryInterface
{
    public function patientInsertUpdate($post);
    // public function deleteCustomer($post);
    public function getCustomerData($post);
}
