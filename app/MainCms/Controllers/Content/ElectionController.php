<?php

namespace App\MainCms\Controllers\Content;

use App\Base\BaseController;
use App\MainCms\Models\ContentVote;
use App\MainCms\Services\ContentElection;
use App\Models\Content\ContentSection;
use Illuminate\Http\Request;

class ElectionController extends BaseController
{
    public function index()
    {
        $data = ['elections' => ContentSection::where('election_enabled', true)
            ->orderByDesc('id')->paginate(15)];

        return view('apps.contents.election.index', compact('data'), ['title' => 'Elections']);
    }

    public function show(Request $request, int $section)
    {
        $section = ContentSection::findOrFail($section);
        abort_unless($section->election_enabled && $section->publish &&
            (int) $section->approval === 1 && $section->detail &&
            config('cmsConfig.module.content.active_childs.section'), 404);

        if (!$section->public && !$request->user()) {
            return redirect()->guest(route(config('cmsConfig.module.user.auth.login') ? 'login.fe' : 'login'));
        }

        $election = app(ContentElection::class);
        $company = $election->company($request->user());
        $data = [
            'memberArea' => $request->routeIs('member.elections.show'),
            'read' => $section,
            'state' => $election->state($section),
            'company' => $company,
            'hasVoted' => $company && ContentVote::where('section_id', $section->id)
                ->where('member_id', $company->id)->exists(),
            'candidates' => $election->candidates($section)->orderBy('position')->orderBy('id')->get(),
            'results' => $election->results($section),
        ];

        return view('web.contents.election.show', compact('data'), [
            'title' => $section->fieldLang()?->name ?? __('election.title'),
        ]);
    }

    public function store(Request $request, int $section)
    {
        $input = $request->validate([
            'post_id' => 'required|integer|min:1',
            'confirmed' => 'accepted',
        ]);
        app(ContentElection::class)->vote(ContentSection::findOrFail($section), $request->user(), (int) $input['post_id']);

        return redirect()->route($request->routeIs('member.elections.vote') ? 'member.elections.show' : 'content.election.show', ['section' => $section])
            ->with('success', __('election.vote_success'));
    }

    public function memberIndex(Request $request)
    {
        abort_unless(config('cmsConfig.module.content.active_childs.section'), 404);
        $elections = ContentSection::with('langs')->where('election_enabled', true)
            ->where('publish', true)->where('approval', 1)->where('detail', true)
            ->whereIn('election_status', ['open', 'closed'])->orderByDesc('id')->paginate(15);
        $company = app(ContentElection::class)->company($request->user());
        $votedIds = $company ? ContentVote::where('member_id', $company->id)
            ->whereIn('section_id', $elections->pluck('id'))->pluck('section_id')->all() : [];
        $data = compact('elections', 'company', 'votedIds');

        return view('apps.contents.election.member-index', compact('data'), ['title' => 'Elections']);
    }

    public function results(int $sectionId)
    {
        $section = ContentSection::findOrFail($sectionId);
        abort_unless($section->election_enabled, 404);
        $election = app(ContentElection::class);
        $data = [
            'read' => $section,
            'state' => $election->state($section),
            'results' => $election->results($section),
        ];

        return view('apps.contents.election.results', compact('data'), ['title' => __('election.results')]);
    }
}
