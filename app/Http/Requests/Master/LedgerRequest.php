<?php

namespace App\Http\Requests\Master;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LedgerRequest extends FormRequest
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

        if ($actionType === 'ledgerInsert') {
            return array(
                'id'           => 'nullable|integer|exists:ledger_masters,id',
                'group_code' => "required",
                'ledger_name'   => 'required|string|max:255|unique:ledger_masters,ledger_name,' . ($this->id ?? 'NULL') . ',id',
                'openingAmount'   => 'required|numeric',
                'nature' => 'required|string',
                'legderStatus'  => 'nullable|in:0,1',
                'can_change'   => 'nullable|string',
            );
        }

        if ($actionType === 'editLegders' || $actionType === 'deleteLedgers') {
            return array(
                'id' => 'required|integer|exists:ledger_masters,id',
            );
        }

        return array(
            'actionType' => 'required|in:ledgerInsert,editLegders,deleteLedgers',
        );
    }

    public function messages(): array
    {
        return [
            'actionType.required'   => 'Please select a valid action.',
            'actionType.in'         => 'Invalid action selected.',
            'id.required'           => 'Ledger ID is required.',
            'id.exists'             => 'Selected ledger does not exist.',
            'group_code'            => "Group Required",
            'ledger_name.required'  => 'Please enter ledger name.',
            'ledger_name.unique'    => 'This ledger name already exists.',
            'ledger_name.max'       => 'Ledger name cannot exceed 255 characters.',
            'naute.required'        => 'Please select ledger nature.',
        ];
    }
}
