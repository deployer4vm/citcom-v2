<?php

namespace App\MainCms\Requests;

use App\Http\Requests\Page\PageMediaRequest as ParentRequest;
use Illuminate\Foundation\Http\FormRequest;

class PageMediaRequest extends ParentRequest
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

        $rules['title'] = 'required';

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
            'youtube_id' => __('page.media.data.field_name.youtube_id'),
            'files.file' => __('page.media.data.field_name.files.file'),
            'title' => __('page.media.data.field_name.title'),
        ];
    }
}
