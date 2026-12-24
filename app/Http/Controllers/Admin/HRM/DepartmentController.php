<?php

namespace App\Http\Controllers\Admin\HRM;

use App\DTOs\DepartmentDTO;
use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Depart\DepartmentRequest;
use App\Services\DepartmentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class DepartmentController extends Controller
{
   public function __construct(
        protected DepartmentService $service
    ) {}

    public function departmentUpdateCreate(DepartmentRequest $post){
        $actionType = $post->actionType;
        switch($actionType){
            case 'InsertDepartment':
                try {
                    if (!Auth::user()->hasPermission('Department',['create','edit'])) {
                        abort(403);
                    }
                    $dto = DepartmentDTO::fromArray($post->validated());
                    $department = $this->service->saveDepartment($dto);
                    if($department){
                        $message = $dto->id? 'Department Updated Successfully!': 'Department Created Successfully!';
                        return ResponseHelper::success($message);
                    }else{
                        return ResponseHelper::failed('Some Thing Went Wrong');
                    }
                } catch (Throwable $e) {
                    Log::error('Department operation failed', ['error' => $e->getMessage(),]);
                    return ResponseHelper::failed('Unable to process your request.');
                }
            break;
            case "toggleStatus":
                if (!Auth::user()->hasPermission('Department','edit')) {
                    abort(403);
                }
                try {
                    $validated = $post->validated();
                    $result = $this->service->toggleStatus($validated['id'],$validated['status']);
                    return ResponseHelper::success('Department Status Updated Successfully!');

                } catch (Throwable $e) {
                    Log::error('Department status update failed', [
                        'error' => $e->getMessage()
                    ]);

                    return ResponseHelper::failed('Unable to update department status.');
                }
            break;
            case "editDepart":
                try {
                    if (!Auth::user()->hasPermission('Department','edit')) {
                        abort(403);
                    }
                    $validated = $post->validated();
                    $result = $this->service->editDepart($validated['id']);
                    return ResponseHelper::success('Department Fatched Successfully!',$result);

                } catch (Throwable $e) {
                    Log::error('Department status update failed', [
                        'error' => $e->getMessage()
                    ]);

                    return ResponseHelper::failed('Unable to update department status.');
                }
            break;
        }
    }
}
