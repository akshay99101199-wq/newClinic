<?php

namespace App\Repo;
use App\Contracts\OpdCustomerRepositoryInterface;
use App\Helper\CommonHelper;
use App\Helper\GerenalLedgerEntryHelper;
use App\Helper\ResponseHelper;
use App\Helper\VoucherEntryHelder;
use App\Models\LedgerMaster;
use App\Models\Patient;
use App\Models\User;
use App\Models\VoucherNo;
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
                    throw new \Exception($upload['message']);
                }
            }

            $prefix = 'CUS';
            $lastEmpCode = User::where('emp_code', 'like', $prefix . '%')->orderBy('id', 'DESC')->value('emp_code');
            $number = $lastEmpCode ? (int) substr($lastEmpCode, 3) + 1 : 1;
            $post['emp_code'] = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);

            // if($post->mobile == User::)
            $userAlreadyExits = User::where('mobile',$post->mobile)->first();

            $insert = [
                "joining_date" => CommonHelper::dateFormatter($post->joining_date),
                "name" => ucwords($post->first_name),
                "last_name" => ucwords($post->last_name),
                "relation" => $post->relation,
                "father_name" =>  ucwords($post->father_name),
                "email" => $post->email,
                "mobile" => $post->mobile,
                "password" => $post->mobile,
                "role_id" => 2,
                "parent_id" => 1,
                "status" => "pending",
                "date_of_birth" => CommonHelper::dateFormatter($post->date_of_birth),
                "gender" => $post->gender,
                "clinic_id" => $post->branchId,
                "created_by" => Auth::id(),
                "age" => $post->age,
            ];

            if(!$post->id){
                $insert["emp_code"] = $post->emp_code;
            }

            // $data = User::updateOrCreate(["id" => $post->id],$insert);
            if (!$post->id && $userAlreadyExits) {
                $data = $userAlreadyExits;
            } else {
                if (!$post->id) {
                    $lastId = User::max('id') + 1;
                    $uhid = 'UHID-' . str_pad($lastId, 6, '0', STR_PAD_LEFT);
                    $insert['uhid'] = $uhid;
                }
                $data = User::updateOrCreate(['id' => $post->id],$insert);
            }

            $tid = Patient::value('id') + 1;
            $token = 'TOKEN'.'-'.$tid;
            $txnNo = 'ADMFEEOPD'.time();

            $insert2 = [
                "token_id" => $token,
                "txnNo" => $txnNo,
                "appointment_date" => CommonHelper::dateFormatter($post->joining_date),
                "patient_id" => $data->id,
                "doctor_id" => $post->designation,
                "branch_id" => $post->branchId,
                "medical_history" => $post->symptoms,
                "status" => "pending",
                "notes" => $post->note,
                "type" => $post->type ?? "walkin",
                "visit_count" => 1,
                "fees" => $post->fee_amount,
                "gst_percentage" => $post->get_pecentage,
                "gst_amount" => $post->gst_amount,
                "total_amount" => $post->total_amount,
                "old_diseases" => $post->old_diseases,
            ];

            // $patient = Patient::updateOrCreate(['patient_id' => $data->id],$insert2);
            $patient = Patient::create($insert2);

            $paymentType = $post->paymenttype;
            if ($paymentType === 'LR001') {
                $voucherType = 'Cash';
            } else{
                $voucherType = 'Bank';
            }

            $branchId = Auth::user()->clinic_id;
            $financialYearId = session('fYId');
            $userId = Auth::id();

            $legders = LedgerMaster::where('ledger_code',$paymentType)->first();
            if (!$legders) {
                throw new \Exception('Payment Ledger Not Found');
            }
            $generatedVoucherNo = VoucherNo::generateVoucherNo($voucherType);

            $vId = VoucherEntryHelder::voucherEntry(
                $txnNo,
                $generatedVoucherNo,
                $post->joining_date,
                $voucherType,
                $legders->ledger_name,
                'Deposit',
                $legders->ledger_name .'- '. $token,
                $financialYearId,
                $branchId,
                $userId,
                null,
                null
            );

            GerenalLedgerEntryHelper::gerenalLedgerEntry($post->joining_date,
                $txnNo,1,
                $data->id,
                $patient->id,
                $post->first_name .' '. $post->last_name,
                $legders->group_code,
                $legders->ledger_code,
                $data->id,
                $legders->ledger_name,
                'Dr',
                $post->total_amount,
                0,
                'manual',
                "OPD Fee of " .'-'. $post->first_name .' '. $post->last_name .' Token No '.$token,
                $generatedVoucherNo,
                $vId->id,
                $branchId,
                $financialYearId,
                $userId
            );

            GerenalLedgerEntryHelper::gerenalLedgerEntry($post->joining_date,
                $txnNo,1,
                $data->id,
                $patient->id,
                $post->first_name .' '. $post->last_name,
                'INC001',
                'LR009',
                $patient->id,
                $legders->ledger_name,
                'Cr',
                0,
                $post->total_amount,
                'manual',
                "OPD Fee of " .'-'. $post->first_name .' '. $post->last_name .' Token No '.$token,
                $generatedVoucherNo,
                $vId->id,
                $branchId,
                $financialYearId,
                $userId
            );


            DB::commit();

            return true;

        }catch(Throwable $e){
            DB::rollBack();

            \Log::error('OPD Patient Insert Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return false;
        }
   }

    public function getCustomerData($post){
        DB::beginTransaction();
        try{
            $user = User::find($post->id);
            if(!$user) throw new \Exception("Patient Not Found");

            $patient = Patient::with(['doctors','patients'])->where('patient_id',$user->id)->get();
            if(!$patient) throw new \Exception("Patient Not Found");
            DB::commit();
            return $patient;
        }catch(Throwable $e){
              DB::rollBack();

            \Log::error('OPD Patient Get Pateint Data Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            throw new \Exception("Some Technical Issue");
        }
   }
}
