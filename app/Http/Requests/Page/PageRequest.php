<?php

namespace App\Http\Requests\Page;

use Illuminate\Foundation\Http\FormRequest;

class PageRequest extends FormRequest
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
        $rules['slug'] = $this->method() == 'POST' ? 'required|string|max:191|unique:pages,slug' : 
                'required|string|max:191|unique:pages,slug,'.$this->id;
        if (!$this->parent) {
            $rules['slug'] = $this->method() == 'POST' ? 'required|string|max:191|unique:urls,slug' : 
                'required|string|max:191|unique:urls,slug,'.$this->url_id;
        }
        $rules['title_'.app()->getLocale()] = 'required';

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
            'slug' => __('global.form.input_caption.slug'),
            'title_'.app()->getLocale() => __('global.form.input_caption.title'),
        ];
    }
}
