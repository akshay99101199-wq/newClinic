<?php

namespace App\Http\Controllers\Admin\HRM;

use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employee\EmployeeRequest;
use App\Models\City;
use App\Models\Company;
use App\Models\Country;
use App\Models\Department;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use App\Services\EmployeeService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    protected $service;
    public function __construct(EmployeeService $service)
    {
        $this->service = $service;
    }

    public function employeeUpdateOrCreate(EmployeeRequest $post){
        $actionType = $post->actionType;
        switch($actionType){
            case 'InsertEmployee':
                try{
                    $data = $post->validated();
                    Log::info('Ledger Request Debug', [
                        'all_data' => $post->all(),
                        'validated_data' => $data,
                    ]);

                    $data = $this->service->employeeUpdateOrCreate($post);
                    $msg = $post->id ? "Record Updated Successfull...!" : "Record Created Successfull...!";
                    if($data == true){
                        return ResponseHelper::success($msg);
                    }else{
                        return ResponseHelper::failed("Some Technical Issue");
                    }

                }catch(Exception $e){
                    return ResponseHelper::failed($e->getMessage(),$e->getLine());
                }
            break;
            // case 'editEmployee':
            //     // dd($post->all());
            //     try{
            //         $data = $post->validated();
            //         Log::info('Ledger Request Debug', [
            //             'all_data' => $post->all(),
            //             'validated_data' => $data,
            //         ]);

                    
            //     }catch(Exception $e){
            //         return ResponseHelper::failed($e->getMessage(),$e->getLine());
            //     }
            // break;
            default :
                return view('errors::404');
        }
    }

    public function assignPermissions(Request $post)
    {
        $actionType = $post->actionType;

        switch ($actionType) {

            // GET EMPLOYEE + ALL PERMISSIONS
            case 'getEmployeeData':

                try {

                    $validator = Validator::make($post->all(), [
                        'id' => 'required|exists:users,id',
                    ]);

                    if ($validator->fails()) {
                        return response()->json([
                            'status' => false,
                            'errors' => $validator->errors(),
                        ]);
                    }

                    $user = User::where('id', $post->id)->first();

                    // Get all available permissions
                    $allPermissions = DB::table('assign_perimissions')
                        ->orderBy('module_name')
                        ->get();

                    // Group permissions module-wise
                    $permissionList = [];

                    foreach ($allPermissions as $permission) {

                        $parts = explode('.', $permission->module_name);

                        if (count($parts) != 2) {
                            continue;
                        }

                        $module = $parts[0];
                        $action = $parts[1];

                        $permissionList[$module][$action] = $permission->id;
                    }

                    // Get assigned permissions
                    $assignedPermissions = [];

                    if ($user) {

                        $assignedPermissions = DB::table('user_permissions as up')
                            ->join(
                                'assign_perimissions as ap',
                                'ap.id',
                                '=',
                                'up.assign_perimission_id'
                            )
                            ->where('up.user_id', $user->id)
                            ->pluck('ap.module_name')
                            ->toArray();
                    }

                    return response()->json([
                        'status' => true,
                        'user' => $user,
                        'permissionList' => $permissionList,
                        'permissions' => $assignedPermissions,
                    ]);

                } catch (\Throwable $e) {

                    return response()->json([
                        'status' => false,
                        'message' => $e->getMessage(),
                    ]);
                }

                break;

            // CREATE / UPDATE USER PERMISSIONS
            case 'permissionSave':

                $validator = Validator::make($post->all(), [
                    'branchId' => 'required',
                    'roleId' => 'required|exists:role_masters,id',
                    'emp_id' => 'required|exists:employees,id',
                    'username' => 'required|string',
                    'password' => 'nullable|string|min:6',
                    'permissions' => 'nullable|array',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => false,
                        'errors' => $validator->errors(),
                    ]);
                }

                DB::beginTransaction();

                try {

                    $employee = Employee::findOrFail($post->emp_id);

                    $role = RoleMaster::findOrFail($post->roleId);

                    // Existing user
                    $existingUser = User::where('emp_id', $employee->id)->first();

                    // Username unique validation
                    $usernameExists = User::where('username', $post->username)
                        ->when($existingUser, function ($query) use ($existingUser) {
                            $query->where('id', '!=', $existingUser->id);
                        })
                        ->exists();

                    if ($usernameExists) {

                        DB::rollBack();

                        return response()->json([
                            'status' => false,
                            'message' => 'Username already exists.',
                        ]);
                    }

                    // Create / Update User
                    $user = User::updateOrCreate(
                        [
                            'emp_id' => $employee->id,
                        ],
                        [
                            'name' => $employee->name,
                            'email' => $employee->email,
                            'mobile' => $employee->mobile,
                            'branchId' => $post->branchId,
                            'role_id' => $post->roleId,
                            'username' => $post->username,
                            'userType' => $role->slug,
                            'status' => '1',

                            'password' => !empty($post->password)
                                ? bcrypt($post->password)
                                : ($existingUser->password ?? bcrypt('123456')),
                        ]
                    );

                    // Delete old permissions
                    DB::table('user_permissions')
                        ->where('user_id', $user->id)
                        ->delete();

                    // Save selected permissions
                    $insertData = [];

                    if (!empty($post->permissions)) {

                        foreach ($post->permissions as $module => $actions) {

                            foreach ($actions as $action => $value) {

                                if (empty($value)) {
                                    continue;
                                }

                                $moduleName = $module . '.' . $action;

                                $permission = DB::table('assign_perimissions')
                                    ->where('module_name', $moduleName)
                                    ->first();

                                if ($permission) {

                                    $insertData[] = [
                                        'role_Id' => $post->roleId,
                                        'user_id' => $user->id,
                                        'assign_perimission_id' => $permission->id,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ];
                                }
                            }
                        }
                    }

                    if (!empty($insertData)) {
                        DB::table('user_permissions')->insert($insertData);
                    }

                    DB::commit();

                    return response()->json([
                        'status' => true,
                        'message' => 'Permission saved successfully.',
                    ]);

                } catch (\Throwable $e) {

                    DB::rollBack();

                    return response()->json([
                        'status' => false,
                        'message' => $e->getMessage(),
                    ]);
                }

                break;

            default:

                return response()->json([
                    'status' => false,
                    'message' => 'Invalid action type.',
                ]);
        }
    }
}
