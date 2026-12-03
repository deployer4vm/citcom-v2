<?php

namespace App\MainCms\Requests\Auth;

use App\Http\Requests\Auth\RegisterRequest as ParentRequest;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends ParentRequest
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
            'phone' => 'required',
            'username' => 'required|regex:/^[\w-]*$/|min:5|unique:users,username|max:15',
            'password' => 'required|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!@$#%]).*$/|confirmed|min:6',
            'g-recaptcha-response' => config('recaptcha.version') == 'v2' &&
                config('cmsConfig.website.package.recaptcha_activate.register') ? 'required' : 'nullable',
            'company_name' => 'required',
            'company_type' => 'required',
            'industry_id' => 'required',
            'province_id' => 'required',
            'city_id' => 'required',
            'company_website' => 'required',
            'year_start' => 'required',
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
            'phone' => __('auth.register.form.input_caption.phone'),
            'password' => __('auth.register.form.input_caption.password'),
            'g-recaptcha-response' => __('auth.register.form.input_caption.recaptcha'),
            'company_name' => __('member.data.field_name.company_name'),
            'company_type' => __('member.data.field_name.company_type'),
            'industry_id' => __('member.data.field_name.business_cores'),
            'province_id' => __('member.data.field_name.province_id'),
            'city_id' => __('member.data.field_name.city_id'),
            'company_website' => __('member.data.field_name.company_website'),
            'year_start' => __('member.data.field_name.year_start'),
        ];
    }
}
