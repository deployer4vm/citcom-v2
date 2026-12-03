<?php

namespace App\MainCms\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;

class MemberMediaRequest extends FormRequest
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
            'title_' . app()->getLocale() => 'required',
            'category' => 'required',
            'files.file' => $this->method() == 'POST' ? 'required|mimes:jpg,jpeg,png,svg,webp|max:500' : 'mimes:jpg,jpeg,png,svg,webp|max:500'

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
            'title_' . app()->getLocale() => __('member.media.data.field_name.title'),
            'category' => __('member.media.data.field_name.category'),
            'files.file' => __('member.media.data.field_name.files.file'),
        ];
    }
}
