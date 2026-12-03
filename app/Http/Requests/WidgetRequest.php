<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WidgetRequest extends FormRequest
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
            'code' => $this->method() == 'POST' ? 'required|unique:widgets,code' : 'required|unique:widgets,code,'.$this->id,
            'moduleable_id' => $this->type != 'text' ? 'required' : 'nullable',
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
            'code' => __('widget.data.field_name.code'),
            'moduleable_id' => __('widget.form.input_caption.moduleable_id'),
        ];
    }
}
