<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'name' => 'required|max:191',
            'email' => $this->method() == 'POST' ? 'required|email|max:191|unique:users,email' : 
                'required|email|max:191|unique:users,email,'.$this->id,
            'username' => $this->method() == 'POST' ? 'required|regex:/^[\w-]*$/|min:5|max:15|unique:users,username' : 
                'required|min:5|max:15|regex:/^[\w-]*$/|unique:users,username,'.$this->id,
            'phone' => 'nullable',
            'roles' => 'required',
            'password' => $this->method() == 'POST' ? 'required|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!@$#%]).*$/|confirmed|min:6' : 
                'nullable|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!@$#%]).*$/|confirmed|min:6',
            'avatar' => 'nullable|max:'.config('cmsConfig.system.file.avatar.size').'
                |mimes:'.config('cmsConfig.system.file.avatar.mimes'),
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
            'name' => __('user.data.field_name.name'),
            'email' => __('user.data.field_name.email'),
            'username' => __('user.data.field_name.username'),
            'roles' => __('user.data_role.name'),
            'phone' => __('user.data.field_name.phone'),
            'password' => __('user.data.field_name.password'),
            'avatar' => __('user.data.field_name.avatar'),
        ];
    }
}
