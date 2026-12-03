<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class TagsRequest extends FormRequest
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
            'slug' => $this->method() == 'POST' ? 'required|string|max:191|unique:tags,slug' : 
                'required|string|max:191|unique:tags,slug,'.$this->id,
            'name_'.app()->getLocale() => 'required'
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
            'slug' => __('master.tags.data.field_name.slug'),
            'name_'.app()->getLocale() => __('master.tags.data.field_name.name'),
        ];
    }
}
