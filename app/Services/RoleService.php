<?php

namespace App\Services;

use App\interface\RoleInterface;

class RoleService
{
    public $roleInterface;
    public function __construct(RoleInterface $roleInterface)
    {
        $this->roleInterface = $roleInterface;
    }

    public function roleStoreUpdate($post){
        return $this->roleInterface->roleStoreUpdate($post);
    }

    public function roleEdit($post)
    {
        return $this->roleInterface->roleEdit($post);
    }
}
