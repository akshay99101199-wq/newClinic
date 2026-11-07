<?php

namespace App\Http\Requests\Master;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FinancialYearRequest extends FormRequest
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
         if ($this->actionType === 'FinancialYearMaster') {
            return [
                'id' => 'nullable|integer|exists:financial_years,id',
                'start_date' => 'required|date_format:d-m-Y',
                'end_date' => 'required|date_format:d-m-Y',
                'audit_performed' => 'required|in:Yes,No',
                'status' => 'required|in:Active,Inactive',
            ];
        }

        if ($this->actionType === 'toggleStatus') {
            return [
                'id' => 'required|exists:financial_years,id',
                'status' => 'required|in:Active,Inactive',
            ];
        }

        if($this->actionType === "editFinancialYear"){
             return [
                'id' => 'required|exists:financial_years,id',
            ];
        }

        return [
            'actionType' => 'required|in:FinancialYearMaster,toggleStatus,editFinancialYear',
        ];
    }
}
