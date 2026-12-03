<?php

namespace App\Http\Requests\Content;

use Illuminate\Foundation\Http\FormRequest;

class ContentPostMediaRequest extends FormRequest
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
        if ((bool)$this->is_youtube) {
            $rules['youtube_id'] = 'required|max:191';
        } else {
            $rules['files.file'] = 'required';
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
            'youtube_id' => __('content.post_media.data.field_name.youtube_id'),
            'files.file' => __('content.post_media.data.field_name.files.file'),
        ];
    }
}
