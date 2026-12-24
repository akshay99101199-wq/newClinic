<?php

namespace App\Http\Controllers\Admin\HRM;

use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Services\RoleService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    protected $roleService;
    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }
    public function roleIndex(Request $post){
        $actionType = $post->actionType;
        switch($actionType){
            case 'roleInsert':
                try {
                    if (!Auth::user()->hasPermission('Role',['create','edit'])) {
                        abort(403);
                    }
                    $rules = array(
                        'role' => 'required|unique:roles,name,' . $post->role_id,
                        'slug' => 'required|unique:roles,slug,' . $post->slug,
                    );

                    $validator = Validator::make($post->all(),$rules);
                    if($validator->fails()){
                        return response()->json(['status' => "failed",'errors' => $validator->errors()]);
                    }

                    $data = $this->roleService->roleStoreUpdate($post);
                    if($data == true){
                        $message = $post->role_id ? 'Record Inserted Successfully' : 'Record Updated Successfully';
                        return ResponseHelper::success($message);
                    }else{
                        return ResponseHelper::failed('Something Went Wrong');
                    }
                } catch (Exception $e) {
                    return response()->json(['status' => "failed",'errors' => $e->getMessage(),'line'   => $e->getLine(),]);
                }
            break;
            case 'editRole':
                try {
                    if (!Auth::user()->hasPermission('Role',['read','edit'])) {
                        abort(403);
                    }
                    if (!Auth::user()->hasPermission('Role',['read','edit'])) {
                        abort(403);
                    }
                    $rules = array(
                        'id' => 'required|exists:roles,id',
                    );

                    $validator = Validator::make($post->all(),$rules);
                    if($validator->fails()){
                        return response()->json(['status' => "failed",'errors' => $validator->errors()]);
                    }

                    $data = $this->roleService->roleEdit($post);
                    if($data == true){
                        $message = 'Record Fetched Successfully';
                        return ResponseHelper::success($message,$data);
                    }else{
                        return ResponseHelper::failed('Something Went Wrong');
                    }
                } catch (Exception $e) {
                    return response()->json(['status' => "failed",'errors' => $e->getMessage(),'line'   => $e->getLine(),]);
                }
            break;
        }
    }
}
