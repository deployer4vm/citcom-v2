<?php

namespace App\Http\Requests\Feature;

use App\Facades\Feature;
use Illuminate\Foundation\Http\FormRequest;

class ConfigRequest extends FormRequest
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
        $rules = [];
        
        if ($this->group == 'default') {
            $rules['logo'] = 'nullable|max:'.config('cmsConfig.system.file.config.logo.size').'
                |mimes:'.config('cmsConfig.system.file.config.logo.mimes');
            $rules['logo_small'] = 'nullable|max:'.config('cmsConfig.system.file.config.logo_small.size').'
                |mimes:'.config('cmsConfig.system.file.config.logo_small.mimes');
            $rules['web_name'] = 'required';
            $rules['content_cover'] = 'nullable|max:'.config('cmsConfig.system.file.config.content_cover.size').'
                |mimes:'.config('cmsConfig.system.file.config.content_cover.mimes');
            $rules['content_banner'] = 'nullable|max:'.config('cmsConfig.system.file.config.content_banner.size').'
                |mimes:'.config('cmsConfig.system.file.config.content_banner.mimes');
        }

        if ($this->group == 'seo') {
            $rules['meta_title'] = 'required';
            $rules['open_graph'] = 'nullable|max:'.config('cmsConfig.system.file.config.open_graph.size').'
                |mimes:'.config('cmsConfig.system.file.config.open_graph.mimes');
            $rules['google_analytic_file'] = 'nullable|max:2048';
        }

        if ($this->group == 'system') {
            $rules['system_email'] = 'required';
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
        $configs = Feature::listConfig([
            ['show', 1]
        ], 0, 0);
        $data['config'] = [];
        foreach ($configs as $key => $value) {
            $data['config'][$value['group']][$value['key']] = $value->toArray();
        }

        return [
            'web_name' => $data['config']['default']['web_name']['name'],
        ];
    }
}
