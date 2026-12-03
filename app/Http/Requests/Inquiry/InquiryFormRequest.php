<?php

namespace App\Http\Requests\Inquiry;

use App\Facades\Inquiry;
use Illuminate\Foundation\Http\FormRequest;

class InquiryFormRequest extends FormRequest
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
        $inquiry = Inquiry::getInquiry($this->id);
        $getFields = Inquiry::listField([
            ['inquiry_id', $this->id],
            ['publish', 1]
        ], 0, false);

        
        foreach ($getFields as $value) {
            $fields[$value['name']] = count($value['validation_convert']) > 0 ? implode('|', $value['validation_convert']) : 'nullable';
        }
        if ($inquiry['config']['form_validation_recaptcha']) {
            $fields['g-recaptcha-response'] = (config('recaptcha.version') == 'v2' && $inquiry['config']['form_validation_recaptcha']
                ) ? 'required' : 'nullable';
        }

        return $fields;
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes()
    {
        $inquiry = Inquiry::getInquiry($this->id);
        $getFields = Inquiry::listField([
            ['inquiry_id', $this->id],
            ['publish', 1]
        ], 0, false);

        
        foreach ($getFields as $value) {
            $fields[$value['name']] = $value->fieldLang()['label'];
        }
        if ($inquiry['config']['form_validation_recaptcha']) {
            $fields['g-recaptcha-response'] = 'Google Recaptcha';
        }

        return $fields;
    }
}
