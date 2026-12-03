<?php

namespace App\Http\Requests\Content;

use Illuminate\Foundation\Http\FormRequest;
use App\MainCms\Models\ContentVote;
use App\Models\Content\ContentSection;

class ContentSectionRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['election_enabled' => $this->boolean('election_enabled')]);

        if (!$this->boolean('election_enabled')) {
            $this->merge([
                'election_status' => 'draft',
                'election_starts_at' => null,
                'election_ends_at' => null,
            ]);
        }
    }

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
            'election_enabled' => 'boolean',
            'election_status' => 'required_if:election_enabled,1|in:draft,open,closed',
            'election_starts_at' => 'nullable|required_if:election_enabled,1|date_format:Y-m-d\TH:i',
            'election_ends_at' => 'nullable|required_if:election_enabled,1|date_format:Y-m-d\TH:i|after:election_starts_at',
            'name_'.app()->getLocale() => 'required|max:191',
            'slug' => $this->method() == 'POST' ? 'required|max:191|unique:urls,slug' : 
                'required|max:191|unique:urls,slug,'.$this->url_id
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $section = $this->route('id') ? ContentSection::find($this->route('id')) : null;
            if (!$section || !$section->election_enabled ||
                !ContentVote::where('section_id', $section->id)->exists()) {
                return;
            }

            if (!$this->boolean('election_enabled')) {
                $validator->errors()->add('election_enabled', __('election.settings_locked'));
            }

            foreach (['election_starts_at', 'election_ends_at'] as $field) {
                if ($section->{$field}?->format('Y-m-d\TH:i') !== $this->input($field)) {
                    $validator->errors()->add($field, __('election.settings_locked'));
                }
            }

            if ($section->election_status !== $this->input('election_status') && $this->input('election_status') !== 'closed') {
                $validator->errors()->add('election_status', __('election.cannot_reopen'));
            }
        });
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes()
    {
        return [
            'election_starts_at' => __('election.starts_at'),
            'election_ends_at' => __('election.ends_at'),
            'election_status' => __('election.status'),
            'name_'.app()->getLocale() => __('global.form.input_caption.name'),
            'slug' => __('global.form.input_caption.slug')
        ];
    }
}
