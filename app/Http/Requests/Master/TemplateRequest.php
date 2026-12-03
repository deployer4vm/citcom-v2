<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class TemplateRequest extends FormRequest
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
        $rules['name'] = 'required|max:191';
        if ($this->method() == 'POST') {
            $rules['module'] = 'required';
            $rules['type'] = 'required';
            $rules['filename'] = 'required|max:191';
        }

        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes()
    {
        return [
            'name' => __('master.template.data.field_name.name'),
            'module' => __('master.template.data.field_name.module'),
            'type' => __('master.template.data.field_name.type'),
            'filename' => __('master.template.data.field_name.filename'),
        ];
    }
}
