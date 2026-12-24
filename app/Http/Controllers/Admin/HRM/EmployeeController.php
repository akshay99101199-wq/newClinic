<?php
namespace App\Http\Controllers\Admin\HRM;

use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employee\EmployeeRequest;
use App\Models\User;
use App\Services\EmployeeService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class EmployeeController extends Controller
{
    protected $service;
    public function __construct(EmployeeService $service)
    {
        $this->service = $service;
    }

    public function employeeUpdateOrCreate(EmployeeRequest $post)
    {
        $actionType = $post->actionType;
        switch ($actionType) {
            case 'InsertEmployee':
                try {
                    if (!Auth::user()->hasPermission('Employee', ['create', 'edit'])) {
                        abort(403);
                    }
                    $data = $post->validated();
                    Log::info('Ledger Request Debug', [
                        'all_data'       => $post->all(),
                        'validated_data' => $data,
                    ]);

                    $data = $this->service->employeeUpdateOrCreate($post);
                    $msg  = $post->id ? "Record Updated Successfull...!" : "Record Created Successfull...!";
                    if ($data == true) {
                        return ResponseHelper::success($msg);
                    } else {
                        return ResponseHelper::failed("Some Technical Issue");
                    }

                } catch (Exception $e) {
                    return ResponseHelper::failed($e->getMessage(), $e->getLine());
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
            default:
                return view('errors::404');
        }
    }


    public function assignPermissions(Request $post)
    {
        $actionType = $post->actionType;
        switch ($actionType) {
            case 'getEmployeeData':
                try {
                    if (!Auth::user()->hasPermission('AssignPermission', ['create', 'edit','read'])) {
                        abort(403);
                    }
                    $rules = array('id' => 'required|exists:users,id');
                    $validator = Validator::make($post->all(),$rules);
                    if ($validator->fails()) {
                        return response()->json(['status' => "failed",'errors' => $validator->errors()], 422);
                    }

                    $user = User::where('id', $post->id)->first();
                    if(!$user){
                        return response()->json(['status' => "failed",'messages' => "Record Not Found"], 422);
                    }
                    $allPermissions = DB::table('assign_perimissions')->orderBy('module_name')->get();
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

                    $assignedPermissions = [];
                    if ($user) {
                        $assignedPermissions = DB::table('user_permissions as up')
                            ->join('assign_perimissions as ap','ap.id','=','up.assign_perimission_id')
                            ->where('up.user_id', $user->id)
                            ->pluck('ap.module_name')
                            ->toArray();
                    }
                 
                    return response()->json([
                        'status'         => 'success',
                        'user'           => $user,
                        'permissionList' => $permissionList,
                        'permissions'    => $assignedPermissions,
                    ]);

                } catch (Throwable $e) {
                    return response()->json(['status'  => "failed",'message' => $e->getMessage(),]);
                }

                break;
            case 'permissionSave':
                DB::beginTransaction();
                try {
                    if (!Auth::user()->hasPermission('AssignPermission', ['create', 'edit'])) {
                        abort(403);
                    }
                    $rules = array(
                        'emp_id'        => 'required|exists:users,id',
                        'permissions'   => 'nullable|array',
                        'permissions.*' => 'nullable|array',
                    );
                    $validator = Validator::make($post->all(),$rules);
                    if ($validator->fails()) {
                        return response()->json(['status' => "failed",'errors' => $validator->errors()], 422);
                    }

                    $user = User::find($post->emp_id);
                    if(!$user){
                        return response()->json(['status' => "failed",'messages' => "Record Not Found"], 422);
                    }

                    // Get existing permissions
                    $existingPermissions = DB::table('user_permissions')
                        ->where('user_id', $user->id)
                        ->pluck('assign_perimission_id')
                        ->toArray();

                    // Get selected permissions
                    $selectedPermissions = [];
                    if ($post->has('permissions')) {
                        foreach ($post->permissions as $module => $actions) {
                            foreach ($actions as $action => $value) {
                                if (! empty($value)) {
                                    $permission = DB::table('assign_perimissions')
                                        ->where('module_name', $module . '.' . $action)
                                        ->first();

                                    if ($permission) {
                                        $selectedPermissions[] = $permission->id;
                                    }
                                }
                            }
                        }
                    }

                    $selectedPermissions = array_unique($selectedPermissions);
                    $newPermissions = array_diff($selectedPermissions,$existingPermissions);
                    $removedPermissions = array_diff($existingPermissions,$selectedPermissions);

                    // Delete removed permissions
                    if (! empty($removedPermissions)) {
                        DB::table('user_permissions')
                            ->where('user_id', $user->id)
                            ->whereIn('assign_perimission_id', $removedPermissions)
                            ->delete();
                    }

                    // Insert new permissions
                    $inserts = [];
                    foreach ($newPermissions as $permissionId) {
                        $inserts[] = [
                            'role_Id'               => $user->role_id,
                            'user_id'               => $user->id,
                            'assign_perimission_id' => $permissionId,
                            'created_at'            => now(),
                            'updated_at'            => now(),
                        ];
                    }

                    if (! empty($inserts)) {
                        DB::table('user_permissions')->insert($inserts);
                    }

                    DB::commit();
                    return response()->json([
                        'status'  => 'success',
                        'message' => 'Permissions assigned successfully.',
                    ], 200);

                } catch (Throwable $e) {
                    DB::rollBack();
                    return response()->json([
                        'status'  => "failed",
                        'message' => $e->getMessage(),
                    ], 400);
                }
            break;

            default:
                return response()->json(['status'  => "failed",'message' => 'Invalid action type.',]);
        }
    }
}
