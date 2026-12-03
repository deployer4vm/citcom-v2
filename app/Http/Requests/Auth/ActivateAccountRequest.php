<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ActivateAccountRequest extends FormRequest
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
            'email' => 'required|email|exists:users,email,active,0',
            'g-recaptcha-response' => config('recaptcha.version') == 'v2' && 
                config('cmsConfig.website.package.recaptcha_activate.activate_account') ? 'required' : 'nullable'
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
            'email' => __('auth.activate.form.input_caption.email'),
            'g-recaptcha-response' => __('auth.activate.form.input_caption.recaptcha'),
        ];
    }

    /**
     * Get the custom message.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function messages()
    {
        return [
            'email.exists' => __('auth.activate.alert.not_found'),
        ];
    }
}
