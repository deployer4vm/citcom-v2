<?php

namespace App\MainCms\Services;

use App\MainCms\Models\ContentVote;
use App\MainCms\Models\Member\Member;
use App\Models\Content\ContentPost;
use App\Models\Content\ContentSection;
use App\Models\User;
use App\Services\UserImpersonation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ContentElection
{
    public function memberElections(): Builder
    {
        return ContentSection::where('election_enabled', true)->where('publish', true)
            ->where('approval', 1)->where('detail', true)->whereIn('election_status', ['open', 'closed']);
    }

    public function dashboardBallots(Request $request): Collection
    {
        $sections = $this->memberElections()->orderByDesc('id')->get()
            ->groupBy(fn (ContentSection $section) => $this->state($section));
        $visible = $sections->get('open', collect())->concat($sections->get('scheduled', collect()));

        if ($visible->isEmpty()) {
            $visible = $sections->get('closed', collect())->take(1);
        }

        $company = $this->company($request->user());
        $canParticipate = !$request->attributes->has(UserImpersonation::class);

        return $visible->map(fn (ContentSection $section) => $this->ballot($section, $company, $canParticipate));
    }

    public function ballot(ContentSection $section, ?Member $company, bool $canParticipate): array
    {
        $state = $this->state($section);
        $hasVoted = $company && ContentVote::where('section_id', $section->id)->where('member_id', $company->id)->exists();

        return [
            'read' => $section,
            'state' => $state,
            'company' => $company,
            'hasVoted' => $hasVoted,
            'candidates' => $this->candidates($section)->orderBy('position')->orderBy('id')->get(),
            'results' => $this->results($section),
            'canVote' => $canParticipate && $state === 'open' && $company && !$hasVoted,
        ];
    }

    public function state(ContentSection $section): string
    {
        if (!$section->election_enabled || !in_array($section->election_status, ['open', 'closed'], true)) {
            return 'draft';
        }

        if ($section->election_status === 'closed') {
            return 'closed';
        }

        if (!$section->election_starts_at || !$section->election_ends_at ||
            $section->election_ends_at <= $section->election_starts_at) {
            return 'draft';
        }

        if (now()->greaterThanOrEqualTo($section->election_ends_at)) {
            return 'closed';
        }

        return now()->lessThan($section->election_starts_at) ? 'scheduled' : 'open';
    }

    public function company(?User $user): ?Member
    {
        if (!$user || !$user->active || $user->trashed()) {
            return null;
        }

        return Member::where('user_id', $user->id)->where('approval', 1)->orderBy('id')->first();
    }

    public function candidates(ContentSection $section): Builder
    {
        return ContentPost::where('section_id', $section->id)
            ->where('publish', 1)->where('approval', 1)
            ->where(function ($query) {
                $query->whereNull('publish_time')->orWhere('publish_time', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('publish_end')->orWhere('publish_end', '>', now());
            });
    }

    public function vote(ContentSection $section, User $user, int $postId): ContentVote
    {
        try {
            return DB::transaction(function () use ($section, $user, $postId) {
                // Serialize submissions for this election and re-read the schedule inside the transaction.
                $section = ContentSection::whereKey($section->id)->lockForUpdate()->firstOrFail();
                if (!$section->publish || (int) $section->approval !== 1 ||
                    !$section->detail || $this->state($section) !== 'open') {
                    throw ValidationException::withMessages(['vote' => __('election.not_open')]);
                }

                $user = User::whereKey($user->id)->lockForUpdate()->first();
                $company = $this->company($user);
                if (!$company) {
                    throw ValidationException::withMessages(['vote' => __('election.not_eligible')]);
                }

                // The company ID always comes from the authenticated account, never request input.
                $company = Member::whereKey($company->id)->where('user_id', $user->id)
                    ->where('approval', 1)->lockForUpdate()->first();
                if (!$company) {
                    throw ValidationException::withMessages(['vote' => __('election.not_eligible')]);
                }

                if (ContentVote::where('section_id', $section->id)->where('member_id', $company->id)->exists()) {
                    throw ValidationException::withMessages(['vote' => __('election.already_voted')]);
                }

                if (!$this->candidates($section)->whereKey($postId)->lockForUpdate()->first(['id'])) {
                    throw ValidationException::withMessages(['vote' => __('election.invalid_candidate')]);
                }

                return ContentVote::create([
                    'section_id' => $section->id,
                    'post_id' => $postId,
                    'member_id' => $company->id,
                    'user_id' => $user->id,
                ]);
            });
        } catch (QueryException $exception) {
            $company = $this->company($user);
            if ($company && ContentVote::where('section_id', $section->id)
                ->where('member_id', $company->id)->exists()) {
                throw ValidationException::withMessages(['vote' => __('election.already_voted')]);
            }

            throw $exception;
        }
    }

    public function results(ContentSection $section): array
    {
        if ($this->state($section) !== 'closed') {
            return ['total' => null, 'candidates' => collect()];
        }

        return $this->tally($section);
    }

    public function tally(ContentSection $section): array
    {
        $counts = ContentVote::where('section_id', $section->id)
            ->selectRaw('post_id, COUNT(*) AS total')->groupBy('post_id')->pluck('total', 'post_id');

        // Keep cast ballots in the tally even if a candidate was subsequently unpublished.
        $candidates = ContentPost::withTrashed()->where('section_id', $section->id)
            ->where(function ($query) use ($counts) {
                $query->where('publish', 1)->where('approval', 1)->orWhereIn('id', $counts->keys());
            })->orderBy('position')->orderBy('id')->get();

        return [
            'total' => (int) $counts->sum(),
            'candidates' => $candidates->map(function ($candidate) use ($counts) {
                return ['candidate' => $candidate, 'votes' => (int) $counts->get($candidate->id, 0)];
            })->sortByDesc('votes')->values(),
        ];
    }
}
