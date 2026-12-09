<?php

namespace App\MainCms\Observers;

use App\MainCms\Models\ContentVote;
use App\Models\Content\ContentSection;
use Illuminate\Validation\ValidationException;

class ElectionSectionObserver
{
    public function creating(ContentSection $section): void
    {
        if ($section->election_enabled && $section->election_status === 'closed') {
            $section->election_closed_at = now();
        }
    }

    public function updating(ContentSection $section): void
    {
        $changesLockedSettings = $section->isDirty(['election_enabled', 'election_starts_at', 'election_ends_at']) ||
            ($section->isDirty('election_status') && $section->election_status !== 'closed');

        if ($section->getOriginal('election_enabled') && $changesLockedSettings &&
            ContentVote::where('section_id', $section->id)->lockForUpdate()->first(['id'])) {
            throw ValidationException::withMessages(['election_status' => __('election.settings_locked')]);
        }

        if ($section->isDirty('election_status')) {
            $section->election_closed_at = null;
            if ($section->election_enabled && $section->election_status === 'closed') {
                $startedAt = $section->getOriginal('election_starts_at');
                $endedAt = $section->getOriginal('election_ends_at');
                $closedAt = now();

                if ($section->getOriginal('election_enabled') && $section->getOriginal('election_status') === 'open' &&
                    $startedAt && $endedAt && $startedAt->lt($endedAt) && $endedAt->lte($closedAt)) {
                    $closedAt = $endedAt;
                }

                $section->election_closed_at = $closedAt;
            }
        }
    }
}
