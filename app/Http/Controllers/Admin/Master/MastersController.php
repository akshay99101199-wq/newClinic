<?php

namespace App\Http\Controllers\Admin\Master;

use App\DTOs\FinancialYearDTO;
use App\Helper\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Master\FinancialYearRequest;
use App\Services\FinancialYearService;
use Illuminate\Support\Facades\Log;
// use Illuminate\Http\Request;
use Throwable;

class MastersController extends Controller
{
    public function __construct(protected FinancialYearService $service){}

    public function financialYearMasters(FinancialYearRequest $post){
        $actionType = $post->actionType;
        switch($actionType){
            case "FinancialYearMaster":
                try{
                    $dto = FinancialYearDTO::fromArray($post->validated());
                    $finacialYear = $this->service->saveFinancialYear($dto);
                    dd($finacialYear);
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
}
