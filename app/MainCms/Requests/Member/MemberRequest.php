<?php

namespace App\MainCms\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;

class MemberRequest extends FormRequest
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
            'company_name' => 'required|max:191',
            'company_type' => 'required|max:191',
            'province_id' => 'required',
            'city_id' => 'required',
            'company_address' => 'required',
            'category_id' => 'required',
            'industry_id' => 'required',
            'stack_id' => 'required',
            'company_website' => 'required',
            'company_phone' => 'required',
            'company_email' => 'required',
            'year_start' => 'required',
            'number_of_employees' => 'required',
            'c_level_name' => 'required|max:191',
            'c_level_position' => 'required|max:191',
            'c_level_email' => $this->method() == 'POST' ? 'required|email|max:191|unique:users,email' :
                'required|email|max:191',
            'c_level_phone' => 'required',
            'revenue' => 'required',
            'slug' => 'required|max:191',
            'username' => $this->method() == 'POST' ? 'required|regex:/^[\w-]*$/|min:5|max:15|unique:users,username' :
                '',
            'password' => $this->method() == 'POST' ? 'required|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!@$#%]).*$/|confirmed|min:6' :
                '',
            'file_compro' => 'mimes:pdf|max:5120',
            'cover.file' => 'mimes:jpg,jpeg,png,svg,webp|max:500',
            'banner.file' => 'mimes:jpg,jpeg,png,svg,webp|max:500'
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
            'company_name' => __('member.data.field_name.company_name'),
            'company_type' => __('member.data.field_name.company_type'),
            'industry_id' => __('member.data.field_name.business_cores'),
            'province_id' => __('member.data.field_name.province_id'),
            'city_id' => __('member.data.field_name.city_id'),
            'company_address' => __('member.data.field_name.company_address'),
            'company_website' => __('member.data.field_name.company_website'),
            'company_phone' => __('member.data.field_name.company_phone'),
            'company_email' => __('member.data.field_name.company_email'),
            'category_id' => __('member.data.field_name.category_id'),
            'stack_id' => __('member.data.field_name.stack_id'),
            'year_start' => __('member.data.field_name.year_start'),
            'number_of_employees' => __('member.data.field_name.number_of_employees'),
            'c_level_name' => __('member.data.field_name.c_level_name'),
            'c_level_position' => __('member.data.field_name.c_level_position'),
            'c_level_email' => __('member.data.field_name.c_level_email'),
            'c_level_phone' => __('member.data.field_name.c_level_phone'),
            'revenue' => __('member.data.field_name.revenue'),
            'slug' => __('global.form.input_caption.slug'),
            'username' => __('user.data.field_name.username'),
            'password' => __('user.data.field_name.password'),
            'file_compro' => __('member.data.field_name.file_compro'),
            'cover.file' => __('global.form.input_caption.cover'),
            'banner.file' => __('global.form.input_caption.banner'),
        ];
    }
}
