<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'email' => 'required|email|unique:users,email|max:191',
            'username' => 'required|regex:/^[\w-]*$/|min:5|unique:users,username|max:15',
            'password' => 'required|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!@$#%]).*$/|confirmed|min:6',
            'agree' => 'required',
            'g-recaptcha-response' => config('recaptcha.version') == 'v2' &&
                config('cmsConfig.website.package.recaptcha_activate.register') ? 'required' : 'nullable'
        ];
    }

    /**
     * Get the attributes.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function attributes()
    {
        return [
            'name' => __('auth.register.form.input_caption.name'),
            'email' => __('auth.register.form.input_caption.email'),
            'username' => __('auth.register.form.input_caption.username'),
            'password' => __('auth.register.form.input_caption.password'),
            'g-recaptcha-response' => __('auth.register.form.input_caption.recaptcha'),
        ];
    }
}
