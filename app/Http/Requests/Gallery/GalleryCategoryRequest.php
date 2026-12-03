<?php

namespace App\Http\Requests\Gallery;

use Illuminate\Foundation\Http\FormRequest;

class GalleryCategoryRequest extends FormRequest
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
            'name_'.app()->getLocale() => 'required|max:191',
            'slug' => $this->method() == 'POST' ? 'required|max:191|unique:gallery_categories,slug' : 
                'required|max:191|unique:gallery_categories,slug,'.$this->id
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
            'name_'.app()->getLocale() => __('global.form.input_caption.name'),
            'slug' => __('global.form.input_caption.slug'),
        ];
    }
}
