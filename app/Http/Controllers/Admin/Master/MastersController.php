<?php

namespace App\Http\Controllers\Admin\Master;

use App\DTOs\FinancialYearDTO;
use App\DTOs\GroupMasterDTO;
use App\DTOs\LedgerMasterDTO;
use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Master\FinancialYearRequest;
use App\Http\Requests\Master\GroupMasterRequest;
use App\Http\Requests\Master\LedgerRequest;
// use Illuminate\Http\Request;
use App\Services\FinancialYearService;
use App\Services\GroupService;
use App\Services\LedgerMasterService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class MastersController extends Controller
{
    public function __construct(
        protected FinancialYearService $service,
        protected GroupService $groupService,
        protected LedgerMasterService $legderservice
    ){}

    public function financialYearMasters(FinancialYearRequest $post){
        $actionType = $post->actionType;
        switch($actionType){
            case "FinancialYearMaster":
                try{
                    if (!Auth::user()->hasPermission('FinacialYear',['create','edit'])) {
                        abort(403);
                    }
                    $dto = FinancialYearDTO::fromArray($post->validated());
                    $finacialYear = $this->service->saveFinancialYear($dto);
                    if($finacialYear){
                        $message = $dto->id? 'Financial Year Updated Successfully!': 'Financial Year Created Successfully!';
                        return ResponseHelper::success($message);
                    }else{
                        return ResponseHelper::failed('Some Thing Went Wrong');
                    }
                }catch(Throwable $e){
                    Log::error('Financial Year operation failed', ['error' => $e->getMessage(),]);
                    return ResponseHelper::failed('Unable to process your request.');
                }
            break;
            case 'editFinancialYear':
                try{
                    if (!Auth::user()->hasPermission('FinacialYear',['read','edit'])) {
                        abort(403);
                    }
                    $validated = $post->validated();
                    $result = $this->service->editFinancialYear($validated['id']);
                    return ResponseHelper::success('Financial Year Fatched Successfully!',$result);
                }catch(Throwable $e){
                    Log::error('Financial Year operation failed', ['error' => $e->getMessage(),]);
                    return ResponseHelper::failed('Unable to process your request.');
                }
            break;
            case "toggleStatus":
                try {
                    if (!Auth::user()->hasPermission('FinacialYear',['read','edit'])) {
                        abort(403);
                    }
                    $validated = $post->validated();
                    $result = $this->service->toggleStatus($validated['id'],$validated['status']);
                    return ResponseHelper::success('Financial Year Status Updated Successfully!');

                } catch (Throwable $e) {
                    Log::error('Financial Year status update failed', ['error' => $e->getMessage()]);
                    return ResponseHelper::failed('Unable to update Financial Year status.');
                }
            break;
        }
    }

    public function groupMasters(GroupMasterRequest $post){
        $actionType = $post->actionType;
        switch($actionType){
            case 'groupInsert' :
                try{
                    if (!Auth::user()->hasPermission('GroupMaster',['create','edit'])) {
                        abort(403);
                    }
                    $data = $post->validated();
                    Log::info('Group Request Debug', [
                        'all_data' => $post->all(),
                        'validated_data' => $data,
                    ]);

                    $dto = GroupMasterDTO::fromArray($post->validated());
                    $group = $this->groupService->save($dto);
                    if($group){
                        $message = $dto->id? 'Group Updated Successfully!': 'Group Created Successfully!';
                        return ResponseHelper::success($message);
                    }else{
                        return ResponseHelper::failed('Some Thing Went Wrong');
                    }
                }catch(Throwable $e){
                    Log::error('Group operation failed', ['error' => $e->getMessage(),]);
                    return ResponseHelper::failed('Unable to process your request.');
                }

                break;

            case 'editGroup' :
                try{
                    if (!Auth::user()->hasPermission('GroupMaster',['read','edit'])) {
                        abort(403);
                    }
                    $validated = $post->validated();
                    $result = $this->groupService->editGroupMaster($validated['id']);
                    return ResponseHelper::success('Group Year Fatched Successfully!',$result);
                }catch(Throwable $e){
                    Log::error('Group Year operation failed', ['error' => $e->getMessage(),]);
                    return ResponseHelper::failed('Unable to process your request.');
                }

                break;
            case 'deleteGroup':
                try{
                    if (!Auth::user()->hasPermission('GroupMaster','delete')) {
                        abort(403);
                    }
                    $validated = $post->validated();
                    $result = $this->groupService->deleteGroupMaster($validated['id']);
                    return ResponseHelper::success('Group Deleted Successfully!',$result);
                }catch(Throwable $e){
                    Log::error('Group operation failed', ['error' => $e->getMessage(),]);
                    return ResponseHelper::failed('Unable to process your request.');
                }
                break;
        }
    }

    public function ledgerMasters(LedgerRequest $post){
        $actionType = $post->actionType;
        switch($actionType){
            case 'ledgerInsert' :
                try{
                    if (!Auth::user()->hasPermission('LedgerMaster',['create','edit'])) {
                        abort(403);
                    }
                    $data = $post->validated();
                    Log::info('Ledger Request Debug', [
                        'all_data' => $post->all(),
                        'validated_data' => $data,
                    ]);

                    $dto = LedgerMasterDTO::fromArray($post->validated());
                    $ledger = $this->legderservice->save($dto);
                    if($ledger){
                        $message = $dto->id? 'Ledger Updated Successfully!': 'Ledger Created Successfully!';
                        return ResponseHelper::success($message);
                    }else{
                        return ResponseHelper::failed('Some Thing Went Wrong');
                    }
                }catch(Throwable $e){
                    Log::error('Ledger operation failed', ['error' => $e->getMessage(),]);
                    return ResponseHelper::failed('Unable to process your request.');
                }

                break;
            case 'editLegders' :
                try{
                    if (!Auth::user()->hasPermission('LedgerMaster',['read','edit'])) {
                        abort(403);
                    }
                    $validated = $post->validated();
                    $result = $this->legderservice->editLegders($validated['id']);
                    return ResponseHelper::success('Ledger Year Fatched Successfully!',$result);
                }catch(Throwable $e){
                    Log::error('Ledger Year operation failed', ['error' => $e->getMessage(),]);
                    return ResponseHelper::failed('Unable to process your request.');
                }

                break;
            case 'deleteLedgers':
                try{
                    if (!Auth::user()->hasPermission('LedgerMaster','delete')) {
                        abort(403);
                    }
                    $validated = $post->validated();
                    $result = $this->legderservice->deleteLedgers($validated['id']);
                    return ResponseHelper::success('Ledger Deleted Successfully!',$result);
                }catch(Throwable $e){
                    Log::error('Ledger operation failed', ['error' => $e->getMessage(),]);
                    return ResponseHelper::failed('Unable to process your request.');
                }
                break;
        }
    }
}
