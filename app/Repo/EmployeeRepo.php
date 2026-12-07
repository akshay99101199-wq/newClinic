<?php

namespace App\Repo;

use App\Helper\CommonHelper;
use App\Helper\ResponseHelper;
use App\interface\EmployeeInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EmployeeRepo implements EmployeeInterface
{
    public function employeeUpdateOrCreate($post){
        // dd($post->all());
        $old_img = null;
        if ($post->id) {
            $user = User::find($post->id);
            $old_img = $user->profile ?? null;
        }

        $upload = null;
        if ($post->hasFile('image-sign')) {
            $upload = CommonHelper::imageUploadHelper('employee',Auth::id(),'image-sign',$post->file('image-sign'),'employee_img',$old_img);

            if (!$upload['status']) {
                ResponseHelper::failed("failed", $upload['message']);
            }
        }

        // $lastEmpCode = User::orderBy('id', 'DESC')->value('emp_code');
        // $number = $lastEmpCode ? (int) substr($lastEmpCode, 3) + 1 : 1;
        // $post['emp_code'] = 'EMP' . str_pad($number, 3, '0', STR_PAD_LEFT);
        $prefix = 'EMP'; 
        $lastEmpCode = User::where('emp_code', 'like', $prefix . '%')->orderBy('id', 'DESC')->value('emp_code');
        $number = $lastEmpCode ? (int) substr($lastEmpCode, 3) + 1 : 1;
        $post['emp_code'] = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);

        $insert = [
            "name" => ucwords($post->first_name),
            "last_name" => ucwords($post->last_name),
            "email" => $post->email,
            "mobile" => $post->mobile,
            "date_of_birth" => CommonHelper::dateFormatter($post->date_of_birth),
            "gender" => $post->gender,
            "branchId" => $post->branchId,
            "joining_date" => CommonHelper::dateFormatter($post->joining_date),
            "department" => $post->department,
            "role_id" => $post->designation,
            "parent_id" => 1,
            "clinic_id" => $post->branchId,
            "blood_group" => $post->blood_group,
            "relation" => $post->relation,
            "father_name" => $post->father_name,
            "about" => $post->about,
            "address" => $post->address,
            "country" => $post->country,
            "state" => $post->state,
            "city" => $post->city,
            "pincode" => $post->pincode,
            "eng_first" => $post->eng_first,
            "relation_first" => $post->relation_first,
            "relation_first_name" => $post->relation_first_name,
            "emg_scnd_number" => $post->emg_scnd_number,
            "emg_scd_relation" => $post->emg_scd_relation,
            "emg_scnd_name" => $post->emg_scnd_name,
            "bank" => $post->bank_name,
            "account" => $post->account,
            "ifsc" => $post->ifsc,
            "branch" => $post->branch,
            "password" => Hash::make($post->password),
            "aadharcard" => $post->aadhar_no,
            "pancard" => $post->pan_no,
            "profile" => $upload['filename'] ?? $old_img,
        ];

        if(!$post->id){
            $insert["emp_code"] = $post->emp_code;
        }

        if ($post->id) {
            $insert["closed_date"] = !empty($post->closed_date)? CommonHelper::dateFormatter($post->closed_date): null;
        }

        $data = User::updateOrCreate(["id" => $post->id],$insert);

        if($data == true){
            return true;
        }else{
            ResponseHelper::failed('Some Technical Issue');
        }
    }

    public function editEmployee($post){
        return User::find($post->id);
    }
}
