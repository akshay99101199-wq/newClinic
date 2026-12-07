<?php

namespace App\Repo;
use App\Contracts\OpdCustomerRepositoryInterface;
use App\Helper\CommonHelper;
use App\Helper\ResponseHelper;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class OpdCustomerRepo implements OpdCustomerRepositoryInterface
{
   public function patientInsertUpdate($post)
   {
        DB::beginTransaction();
        try{
            $old_img = null;
            if ($post->id) {
                $user = User::find($post->id);
                $old_img = $user->profile ?? null;
            }

            $upload = null;
            if ($post->hasFile('image-sign')) {
                $upload = CommonHelper::imageUploadHelper('customer',Auth::id(),'image-sign',$post->file('image-sign'),'customer_img',$old_img);
                if (!$upload['status']) {
                    ResponseHelper::failed("failed", $upload['message']);
                }
            }

            $prefix = 'CUS'; 
            $lastEmpCode = User::where('emp_code', 'like', $prefix . '%')->orderBy('id', 'DESC')->value('emp_code');
            $number = $lastEmpCode ? (int) substr($lastEmpCode, 3) + 1 : 1;
            $post['emp_code'] = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);

            $txnNo = 'TOKEN'.time(); 

            $insert = [
                "joining_date" => CommonHelper::dateFormatter($post->joining_date),
                "name" => ucwords($post->first_name),
                "last_name" => ucwords($post->last_name),
                "relation" => $post->relation,
                "father_name" =>  ucwords($post->father_name),
                "email" => $post->email,
                "mobile" => $post->email,
                "date_of_birth" => CommonHelper::dateFormatter($post->date_of_birth),
                "gender" => $post->gender,
                "clinic_id" => $post->branchId,
            ];

            if(!$post->id){
                $insert["emp_code"] = $post->emp_code;
            }


            $data = User::updateOrCreate(["id" => $post->id],$insert);
            $token = '';
            $insert2 = [
                "token_id" => $token,
                "txnNo" => $txnNo,
                "appointment_date" => CommonHelper::dateFormatter($post->joining_date),
                "patient_id" => $data->id,
                "doctor_id" => $post->designation,
                "branch_id" => $post->branchId,
                "medical_history" => $post->medical_history,
                "status" => "pending",
                "notes" => $post->note,
                "type" => $post->type,
                "visit_count" => 1,
                "fees" => $post->fee_amount,
                "gst_percentage" => $post->get_pecentage,
                "gst_amount" => $post->gst_amount,
                "total_amount" => $post->total_amount,
            ];

            
            $patient = Patient::updateOrCreate(['patient_id',$data->id],$insert2);

            // $gerenalLedger = 

        }catch(Throwable $e){
            DB::rollback();
            return ResponseHelper::failed($e->getMessage());
        }
   }
}
