<?php
namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $actionType = $this->input('actionType');
        if ($actionType == "patientInsertUpdate") {
            return [
                "joining_date"  => "required|date_format:d-m-Y",
                "first_name"    => "required|string",
                "last_name"     => "nullable|string",
                "relation"      => "required|string",
                "father_name"   => "required|string",
                'email'         => 'nullable|email|unique:users,email,' . $this->id,
                "mobile"        => "required|digits:10",
                "date_of_birth" => "nullable|date_format:d-m-Y",
                "gender"        => "required|in:Male,Female,Other",
                "branchId"      => "required",
                "designation"   => "required",
                "fee_amount"    => "required|numeric",
                "get_pecentage" => "nullable",
                "gst_amount"    => "nullable|numeric",
                "total_amount"  => "required|numeric",
                'image-sign'    => 'nullable|image|max:2048',
                'old_diseases' => 'nullable|string',
                'age'          => 'requied|string'
            ];
        }

        if($actionType == "deleteCustomer" || $actionType == "getCustomerData"){
            return [
                "id" => "required|exists:users,id"
            ];
        }

        return ['actionType' => "required|in:patientInsertUpdate,deleteCustomer,getCustomerData"];
    }

    public function messages(): array
    {
        return [
            'actionType.required'       => 'Please select a valid action.',
            'actionType.in'             => 'Invalid action selected.',
            'joining_date.required'     => 'Please select joining date.',
            'joining_date.date_format'  => 'Joining date must be in DD-MM-YYYY format.',
            'first_name.required'       => 'Please enter patient first name.',
            'first_name.string'         => 'First name must be valid text.',
            'last_name.string'          => 'Last name must be valid text.',
            'relation.required'         => 'Please select patient relation.',
            'relation.string'           => 'Please enter a valid relation.',
            'father_name.required'      => 'Please enter father name.',
            'father_name.string'        => 'Father name must be valid text.',
            'email.email'               => 'Please enter a valid email address.',
            'email.unique'              => 'This email address is already registered.',
            'mobile.required'           => 'Please enter patient mobile number.',
            'mobile.digits'             => 'Mobile number must be exactly 10 digits.',
            'date_of_birth.date_format' => 'Date of birth must be in DD-MM-YYYY format.',
            'gender.required'           => 'Please select patient gender.',
            'gender.in'                 => 'Please select a valid gender.',
            'branchId.required'         => 'Please select patient branch.',
            'designation.required'      => 'Please select patient designation.',
            'fee_amount.required'       => 'Please enter fee amount.',
            'fee_amount.numeric'        => 'Fee amount must be a valid number.',
            'get_pecentage'             => 'Please enter a valid percentage.',
            'gst_amount.numeric'        => 'GST amount must be a valid number.',
            'total_amount.required'     => 'Please enter total amount.',
            'total_amount.numeric'      => 'Total amount must be a valid number.',
            'image-sign.image'          => 'Please upload a valid patient image.',
            'image-sign.max'            => 'Patient image size must not exceed 2 MB.',
            'age'                       => 'Patient Age Required'
        ];
    }
}
