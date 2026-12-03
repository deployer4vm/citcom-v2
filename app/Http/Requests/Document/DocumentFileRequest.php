<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class DocumentFileRequest extends FormRequest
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
        $type = $this->type;

        $rules['type'] = $this->method() == 'POST' ? 'required' : 'nullable';

        if ($type == '0') {
            $rules['file_document'] = $this->method() == 'POST' ? 'required|max:' . config('cmsConfig.system.file.document.size') .
                '|mimes:' . config('cmsConfig.system.file.document.mimes') :
                'nullable|max:' . config('cmsConfig.system.file.document.size') .
                '|mimes:' . config('cmsConfig.system.file.document.mimes');
        }

        if ($type == '1') {
            $rules['filemanager'] = 'required';
        }

        if ($type == '2') {
            $rules['file_url'] = 'required';
        }

        return $rules;
    }
}