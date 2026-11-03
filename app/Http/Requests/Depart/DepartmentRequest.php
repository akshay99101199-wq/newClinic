<?php

namespace App\Http\Requests\Depart;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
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
        if ($this->actionType === 'InsertDepartment') {
            return [
                'id' => 'nullable|integer|exists:departments,id',
                'department' => 'required|string|max:191',
                'description' => 'nullable|string',
                'status' => 'required|in:Active,Closed',
            ];
        }

        if ($this->actionType === 'toggleStatus') {
            return [
                'id' => 'required|exists:departments,id',
                'status' => 'required|in:Active,Closed',
            ];
        }

        if($this->actionType === "editDepart"){
             return [
                'id' => 'required|exists:departments,id',
            ];
        }

        return [
            'actionType' => 'required|in:InsertDepartment,toggleStatus,editDepart',
        ];
    }
}
