<?php

namespace App\Http\Requests\Employee;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $actionType = $this->input('actionType');
        if($actionType == "InsertEmployee"){
            return [
                'image-sign' => 'nullable|image|max:2048',
                'first_name' => 'required|string',
                'last_name' => 'nullable|string',
                'email' => 'required|email|unique:users,email,'.$this->id,
                'mobile' => 'required|digits:10',
                'relation' => "required|string",
                'father_name' => "required|string",
                // 'emp_code' => 'required|unique:users,emp_code',

                'date_of_birth' => 'required',
                'gender' => 'required|in:Male,Female,Other',
                'branchId' => 'required|exists:companies,id',
                'joining_date' => 'required',
                'department' => 'required|string',
                'designation' => 'required',
                'blood_group' => 'required|string',

                'about' => 'nullable|string',
                'address' => 'required|string',
                'country' => 'required',
                // 'state' => 'required',
                // 'city' => 'required',
                'pincode' => 'required|digits:6',

                'eng_first' => 'nullable|string',
                'relation_first' => 'nullable|string',
                'relation_first_name' => 'nullable|string',
                'emg_scnd_number' => 'nullable|string',
                'emg_scd_relation' => 'nullable|string',
                'emg_scnd_name' => 'nullable|string',

                'bank_name' => 'nullable|string',
                'account' => 'nullable|string',
                'ifsc' => 'nullable|string',
                'branch' => 'nullable|string',

               'password' => 'nullable|min:6|max:8|required_without:id',
                'confirm_password' => 'nullable|same:password|required_with:password',
                'aadhar_no' => 'required|unique:users,aadharcard,'.$this->id,
                'pan_no' => 'required|unique:users,pancard,'.$this->id,
            ];
        }
        if($actionType == "editEmployee"){
            return array("id" => "required|exists:users,id");
        }
        return [
            'actionType' => 'required|in:InsertEmployee,editEmployee,groupUpdate,deleteGroup',
        ];
    }

    
public function messages(): array
{
    return [
        // Action
        'actionType.required' => 'Please select a valid action.',
        'actionType.in' => 'Invalid action selected.',

        // Image
        'image-sign.image' => 'Please upload a valid employee image.',
        'image-sign.max' => 'Employee image size must not exceed 2 MB.',

        // Personal Details
        'first_name.required' => 'Please enter employee first name.',
        'first_name.string' => 'First name must be valid text.',

        'last_name.string' => 'Last name must be valid text.',

        'email.required' => 'Please enter employee email address.',
        'email.email' => 'Please enter a valid email address.',
        'email.unique' => 'This email address is already registered.',

        'mobile.required' => 'Please enter employee mobile number.',
        'mobile.digits' => 'Mobile number must be exactly 10 digits.',

        'relation.required' => 'Please select employee relation.',
        'relation.string' => 'Please enter a valid relation.',

        'father_name.required' => 'Please enter father name.',
        'father_name.string' => 'Father name must be valid text.',

        'date_of_birth.required' => 'Please select employee date of birth.',
        'date_of_birth.date_format' => 'Date of birth must be in DD-MM-YYYY format.',

        'gender.required' => 'Please select employee gender.',
        'gender.in' => 'Please select a valid gender.',

        'branchId.required' => 'Please select employee branch.',
        'branchId.exists' => 'Selected branch does not exist.',

        'joining_date.required' => 'Please select employee joining date.',
        'joining_date.date_format' => 'Joining date must be in DD-MM-YYYY format.',

        'department.required' => 'Please select employee department.',
        'department.string' => 'Department must be valid text.',

        'designation.required' => 'Please select employee designation.',

        'blood_group.required' => 'Please select employee blood group.',
        'blood_group.string' => 'Please select a valid blood group.',

        // Address Details
        'address.required' => 'Please enter employee address.',
        'address.string' => 'Address must be valid text.',

        'country.required' => 'Please select country.',
        // 'state.required' => 'Please select state.',
        // 'city.required' => 'Please select city.',

        'pincode.required' => 'Please enter pincode.',
        'pincode.digits' => 'Pincode must be exactly 6 digits.',

        // Password
        'password.required' => 'Please enter password.',
        'password.min' => 'Password must be at least 6 characters.',
        'password.max' => 'Password cannot exceed 8 characters.',

        'confirm_password.required' => 'Please confirm your password.',
        'confirm_password.same' => 'Confirm password does not match password.',

        // Identity Details
        'aadhar_no.required' => 'Please enter employee Aadhaar number.',
        'aadhar_no.unique' => 'This Aadhaar number is already registered.',

        'pan_no.required' => 'Please enter employee PAN number.',
        'pan_no.unique' => 'This PAN number is already registered.',

        // Emergency Contact
        'eng_first.string' => 'Please enter a valid emergency contact number.',
        'relation_first.string' => 'Please enter a valid emergency contact relation.',
        'relation_first_name.string' => 'Please enter a valid emergency contact name.',
        'emg_scnd_number.string' => 'Please enter a valid second emergency contact number.',
        'emg_scd_relation.string' => 'Please enter a valid second emergency contact relation.',
        'emg_scnd_name.string' => 'Please enter a valid second emergency contact name.',

        // Bank Details
        'bank_name.string' => 'Please enter a valid bank name.',
        'account.string' => 'Please enter a valid bank account number.',
        'ifsc.string' => 'Please enter a valid IFSC code.',
        'branch.string' => 'Please enter a valid bank branch name.',
    ];
}

}
