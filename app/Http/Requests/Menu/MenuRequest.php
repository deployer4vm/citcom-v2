<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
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
        $notFromModule = isset($this->config['not_from_module']) ? $this->config['not_from_module'] : 0;

        return [
            'title_'.config('app.fallback_locale') => $notFromModule ? 'required|max:191' : 'nullable',
            'module' => !$notFromModule ? 'required' : 'nullable',
            'menuable_id' => !$notFromModule ? 'required' : 'nullable',
            'config.url' => $notFromModule ? 'required' : 'nullable',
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
            'title_'.config('app.fallback_locale') => __('menu.data.field_name.title'),
            'module' => __('global.table.column_name.module'),
            'menuable_id' => __('menu.form.input_caption.content'),
            'config.url' => __('menu.data.field_name.config.url'),
        ];
    }
}
