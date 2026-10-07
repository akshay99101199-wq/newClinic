<?php

namespace App\Repo;

use App\Helper\CommonHelper;
use App\Helper\ResponseHelper;
use App\interface\CompanyInterface;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;

class CompanyRepo implements CompanyInterface
{
    public function companyStoreUpdate($post){
        $oldLogo = null;
        if ($post->company_id) {
            $company = Company::find($post->company_id);
            $oldLogo = $company->logo ?? null;
        }

        $upload = null;
        if ($post->hasFile('logo')) {
            $upload = CommonHelper::imageUploadHelper('company',Auth::id(),'logo',$post->file('logo'),'company_logo',$oldLogo);

            if (!$upload['status']) {
                ResponseHelper::failed("failed", $upload['message']);
            }
        }

        $insert = [
            "reg_date"     => CommonHelper::dateFormatter($post->reg_date),
            "reg_no"       => $post->reg_no,
            "company_name" => ucwords($post->company_name),
            "email_id"     => $post->email_id,
            "phone_no"     => $post->mobile,
            "pan_no"       => $post->pan_no,
            "gst_no"       => $post->gst_no,
            "address"      => $post->address,
            "status"       => $post->status,
            "logo"         => $upload['filename'] ?? $oldLogo,
        ];

        if ($post->company_id) {
            $insert["closed_date"] = !empty($post->closed_date)? CommonHelper::dateFormatter($post->closed_date): null;
        }

        $data = Company::updateOrCreate(["id" => $post->company_id],$insert);

        if($data == true){
            return true;
        }else{
            ResponseHelper::failed('Some Technical Issue');
        }
    }

    public function companyEdit($post){
        $company = Company::where('id',$post->id)->first();
        if(!$company) ResponseHelper::failed('Record Not Found');
        return $company;
    }

    public function toggleSavingPlanStatus($post){
        $company = Company::where('id',$post->id)->first();
        if(!$company) ResponseHelper::failed('Record Not Found');
        $company->update([
            "closed_date" => $post->status == "active" ? null : now(),
            "status" => $post->status
        ]);

        return true;
    }
}

