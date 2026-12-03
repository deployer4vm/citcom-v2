<?php

namespace App\Http\Requests\Banner;

use Illuminate\Foundation\Http\FormRequest;

class BannerFileRequest extends FormRequest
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
        $imageType = $this->image_type;
        $videoType = $this->video_type;

        $rules['type'] =  $this->method() == 'POST' ? 'required' : 'nullable';

        if ($type == '0') {

            $rules['image_type'] = $this->method() == 'POST' ? 'required' : 'nullable';
            
            if ($imageType == '0') {
                $rules['file_image_upload'] = $this->method() == 'POST' ? 'required|max:'.config('cmsConfig.system.file.banner.size').
                    '|mimes:'.config('cmsConfig.system.file.banner.mimes_image') : 
                    'nullable|max:'.config('cmsConfig.system.file.banner.size').
                    '|mimes:'.config('cmsConfig.system.file.banner.mimes_image');
            }

            if ($imageType == '1') {
                $rules['file_filemanager'] = 'required';
            }

            if ($imageType == '2') {
                $rules['file_url'] = 'required';
            }

        }

        if ($type == '1') {

            $rules['video_type'] = $this->method() == 'POST' ? 'required' : 'nullable';

            if ($videoType == '0') {
                $rules['file_video_upload'] = $this->method() == 'POST' ? 'required|max:'.config('cmsConfig.system.file.banner.size').
                    '|mimes:'.config('cmsConfig.system.file.banner.mimes_video') : 
                    'nullable|max:'.config('cmsConfig.system.file.banner.size').
                    '|mimes:'.config('cmsConfig.system.file.banner.mimes_video');
            }

            if ($videoType == '1') {
                $rules['file_youtube'] = 'required';
            }

            $rules['thumbnail'] = 'nullable|max:'.config('cmsConfig.system.file.banner.thumbnail.size').
                '|mimes:'.config('cmsConfig.system.file.banner.thumbnail.mimes');
        } 
        
        if ($type == '2') {
            $rules['title_'.app()->getLocale()] = 'required';
        }

        return $rules;
    }
}
