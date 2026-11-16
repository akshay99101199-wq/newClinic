<?php
namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class GroupMasterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $actionType = $this->input('actionType');

        if ($actionType === 'groupInsert') {
            return [
                'id'           => 'nullable|integer|exists:group_masters,id',
                'group_name'   => 'required|string|max:255|unique:group_masters,group_name,' . ($this->id ?? 'NULL') . ',id',
                'group_type'   => 'required|string|in:Asset,Liability,Capital,Trading,Expenses,Income',
                'group_nature' => 'required|string',
                'groupStatus'  => 'nullable|in:0,1',
                'can_change'   => 'nullable|string',
            ];
        }

        if ($actionType === 'editGroup' || $actionType === 'deleteGroup') {
            return [
                'id' => 'required|integer|exists:group_masters,id',
            ];
        }

        return [
            'actionType' => 'required|in:groupInsert,editGroup,groupUpdate,deleteGroup',
        ];
    }

    public function messages(): array
    {
        return [
            'actionType.required'   => 'Please select a valid action.',
            'actionType.in'         => 'Invalid action selected.',
            'id.required'           => 'Group ID is required.',
            'id.exists'             => 'Selected group does not exist.',
            'group_name.required'   => 'Please enter group name.',
            'group_name.unique'     => 'This group name already exists.',
            'group_name.max'        => 'Group name cannot exceed 255 characters.',
            'group_type.required'   => 'Please select group type.',
            'group_nature.required' => 'Please select group nature.',
        ];
    }
}
