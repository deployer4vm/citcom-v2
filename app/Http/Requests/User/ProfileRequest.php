<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ProfileRequest extends FormRequest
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
        $validate['avatar'] = 'nullable|max:'.config('cmsConfig.system.file.avatar.size').'|
            mimes:'.config('cmsConfig.system.file.avatar.mimes');
        $validate['name'] = 'required|max:191';
        $validate['email'] = 'required|max:191|email|unique:users,email,'.Auth::user()->id;
        $validate['username'] = 'required|regex:/^[\w-]*$/|max:15|min:5|unique:users,username,'.Auth::user()->id;
        $validate['phone'] = 'nullable|numeric';

        if ($this->password != '') {
            $validate['old_password'] = 'required|min:6';
            $validate['password'] = 'nullable|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!@$#%]).*$/|confirmed|min:6|different:old_password';
        }
        
        return $validate;
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'avatar' => __('user.data.field_name.avatar'),
            'name' => __('user.data.field_name.name'),
            'email' => __('user.data.field_name.email'),
            'username' => __('user.data.field_name.username'),
            'phone' => __('user.data.field_name.phone'),
            'old_password' =>  __('user.profile.form.input_caption.old_password'),
            'password' => __('user.data.field_name.password'),
        ];
    }
}
