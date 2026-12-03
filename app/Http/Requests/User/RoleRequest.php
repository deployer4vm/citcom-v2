<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'label' => 'required|string|max:191',
            'name' => $this->method() == 'POST' ? 'required|string|max:191|unique:roles,name' : 
                'required|string|max:191|unique:roles,name,'.$this->id,
            'level' => 'required'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes()
    {
        return [
            'label' => __('user.role.data.field_name.label'),
            'name' => __('user.role.data.field_name.name'),
            'level' => __('user.role.data.field_name.level'),
        ];
    }
}
