<?php

namespace App\Repo;
use App\interface\RoleInterface;
use App\Models\Role;
use Exception;
use Throwable;

class RoleRepo implements RoleInterface
{
    public function roleStoreUpdate($post){
        try{
            $role = Role::updateOrCreate(
                ['id' => $post->role_id],
                ['name' => $post->role,'slug' => $post->slug,]
            );
            if($role == true){
                return true;
            }else{
                throw new Exception('Some Technical Issue');
            }
        }catch(Throwable $e){
            throw new Exception($e->getMessage());
        }
    }

    public function roleEdit($post){
        $role = Role::find($post->id);
        if($role == true){
            return $role;
        }else{
            throw new Exception('Some Technical Issue');
        }
    }
}

