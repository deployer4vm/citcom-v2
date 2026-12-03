<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;

class MenuCategoryRequest extends FormRequest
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
            'code' => $this->method() == 'POST' ? 'required|string|max:191|unique:menu_categories,code' : 
                'required|string|max:191|unique:menu_categories,code,'.$this->id,
            'name' => 'required|string|max:191',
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
            'code' => __('menu.category.data.field_name.code'),
            'name' => __('menu.category.data.field_name.name'),
        ];
    }
}
