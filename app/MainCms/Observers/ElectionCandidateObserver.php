<?php

namespace App\MainCms\Observers;

use App\MainCms\Models\ContentVote;
use App\Models\Content\ContentPost;
use Illuminate\Validation\ValidationException;

class ElectionCandidateObserver
{
    public function updating(ContentPost $post): void
    {
        if ($post->isDirty('section_id') && ContentVote::whereIn('section_id', [
            $post->section_id, $post->getOriginal('section_id'),
        ])->exists()) {
            throw ValidationException::withMessages(['vote' => __('election.candidate_locked')]);
        }
    }

    public function deleting(ContentPost $post): void
    {
        if (ContentVote::where('section_id', $post->section_id)->exists()) {
            throw ValidationException::withMessages(['vote' => __('election.candidate_locked')]);
        }
    }
}
