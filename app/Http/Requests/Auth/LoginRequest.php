<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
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
        $checkRecaptcha = config('recaptcha.version') == 'v2' && (
            request()->segment(1) == 'login' ? config('cmsConfig.website.package.recaptcha_activate.login') : 
            config('cmsConfig.website.package.recaptcha_activate.login_backend')
        ); 

        return [
            'username' => 'required|string|min:5|exists:users,'.$this->loginType().',active,1',
            'password' => 'required|string|min:6',
            'g-recaptcha-response' => $checkRecaptcha ? 'required' : 'nullable'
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
            'username' => __('auth.login.form.input_caption.username'),
            'password' => __('auth.login.form.input_caption.password'),
            'g-recaptcha-response' => __('auth.login.form.input_caption.recaptcha'),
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
            'username.exists' => __('auth.login.alert.not_found'),
        ];
    }

    /**
     * Get form input.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function forms()
    {
        return [
            $this->loginType() => $this->username,
            'password' => $this->password,
        ];
    }

    /**
     * Get the login type.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    private function loginType()
    {
        $loginType = filter_var($this->username, FILTER_VALIDATE_EMAIL) ?
                    'email' : 'username';

        return $loginType;
    }
}
