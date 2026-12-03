<?php

namespace App\MainCms\Observers;

use App\MainCms\Models\ContentVote;
use App\Models\Content\ContentSection;
use Illuminate\Validation\ValidationException;

class ElectionSectionObserver
{
    public function updating(ContentSection $section): void
    {
        if (!$section->getOriginal('election_enabled') ||
            !ContentVote::where('section_id', $section->id)->exists()) {
            return;
        }

        if ($section->isDirty(['election_enabled', 'election_starts_at', 'election_ends_at']) ||
            ($section->isDirty('election_status') && $section->election_status !== 'closed')) {
            throw ValidationException::withMessages(['election_status' => __('election.settings_locked')]);
        }
    }
}
