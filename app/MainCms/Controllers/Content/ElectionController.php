<?php

namespace App\MainCms\Controllers\Content;

use App\Base\BaseController;
use App\Http\Controllers\DashboardController;
use App\MainCms\Models\ContentVote;
use App\MainCms\Services\ContentElection;
use App\Models\Content\ContentSection;
use App\Services\UserImpersonation;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ElectionController extends BaseController
{
    private const REPORT_TIMEZONE = 'Asia/Jakarta';

    public function index(Request $request)
    {
        $search = trim($request->string('q')->toString());
        $limit = $request->integer('limit', 15);
        $limits = array_unique([15, ...config('cmsConfig.system.filter.limit')]);
        $query = ContentSection::where('election_enabled', true);

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('slug', 'like', '%'.$search.'%')
                    ->orWhereHas('langs', fn ($langs) => $langs->where('name', 'like', '%'.$search.'%'));
            });
        }

        $data = [
            'elections' => $query->orderByDesc('id')
                ->paginate(in_array($limit, $limits) ? $limit : 15)
                ->appends(['q' => $search !== '' ? $search : null, 'limit' => $request->has('limit') ? $limit : null]),
            'search' => $search,
            'limits' => $limits,
        ];

        return view('apps.contents.election.index', compact('data'), [
            'title' => 'Elections',
            'breadcrumbs' => ['Elections' => ''],
        ]);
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
        $memberArea = $request->routeIs('member.elections.show');
        $data = [
            'memberArea' => $memberArea,
        ] + $election->ballot(
            $section,
            $memberArea ? $election->company($request->user()) : null,
            $memberArea && !$request->attributes->has(UserImpersonation::class),
        );

        $view = $memberArea ? 'web.contents.election.show' : 'web.contents.section.list.election';

        return view($view, compact('data'), [
            'title' => $section->fieldLang()?->name ?? __('election.title'),
        ]);
    }

    public function store(Request $request, int $section)
    {
        $dashboard = $request->routeIs('member.dashboard.elections.vote');
        if ($dashboard) {
            abort_unless(config('cmsConfig.module.content.active_childs.section'), 404);
            abort_unless($request->user()->hasRole('member'), 403);
            $dashboardUrl = route(DashboardController::routeFor($request->user())).'#dashboard-elections';
        }

        try {
            $input = $request->validate([
                'post_id' => 'required|integer|min:1',
                'confirmed' => 'accepted',
            ]);
            app(ContentElection::class)->vote(ContentSection::findOrFail($section), $request->user(), (int) $input['post_id']);
        } catch (ValidationException $exception) {
            if ($dashboard) {
                $exception->errorBag('dashboardElection')->redirectTo($dashboardUrl);
            }

            throw $exception;
        }

        if ($dashboard) {
            return redirect()->to($dashboardUrl)->with('dashboardElectionVote', true);
        }

        return redirect()->route('member.elections.show', ['section' => $section])
            ->with('success', __('election.vote_success'));
    }

    public function memberIndex(Request $request)
    {
        abort_unless(config('cmsConfig.module.content.active_childs.section'), 404);
        $election = app(ContentElection::class);
        $elections = $election->memberElections()->with('langs')->orderByDesc('id')->paginate(15);
        $company = $election->company($request->user());
        $votedIds = $company ? ContentVote::where('member_id', $company->id)
            ->whereIn('section_id', $elections->pluck('id'))->pluck('section_id')->all() : [];
        $data = compact('elections', 'company', 'votedIds');

        return view('apps.contents.election.member-index', compact('data'), [
            'title' => 'Elections',
            'breadcrumbs' => ['Elections' => ''],
        ]);
    }

    public function results(Request $request, int $sectionId)
    {
        $section = ContentSection::findOrFail($sectionId);
        abort_unless($section->election_enabled, 404);
        $election = app(ContentElection::class);
        $state = $election->state($section);
        $export = $request->boolean('export');
        if ($export) {
            abort_unless($state === 'closed', 403);
        }
        $canMonitor = $request->user()->can('elections') || $request->user()->hasRole('admin|super|webdev');
        $showChart = $canMonitor && in_array($state, ['open', 'closed'], true);
        if ($request->boolean('live')) {
            abort_unless($showChart, 403);
        }

        $closedAt = $state === 'closed'
            ? $section->election_closed_at ?? ($section->election_status === 'open' ? $section->election_ends_at : null)
            : null;

        $data = [
            'read' => $section,
            'state' => $state,
            'results' => $showChart || $state === 'closed' ? $election->tally($section) : null,
            'closedAt' => $closedAt?->copy()->setTimezone(self::REPORT_TIMEZONE),
            'updatedAt' => now(self::REPORT_TIMEZONE),
        ];

        if ($export) {
            return $this->exportResults($data);
        }

        if ($request->boolean('live')) {
            return response()->view('apps.contents.election.includes.tally-chart', compact('data'))
                ->header('Cache-Control', 'private, no-store');
        }

        $backToElections = $request->user()->canAny(['elections', 'feature']);
        $backUrl = route($backToElections ? 'feature.elections' : 'content.section.list');

        return response()->view('apps.contents.election.results', compact('data') + [
            'title' => 'Election Results',
            'breadcrumbs' => [
                ($backToElections ? 'Elections' : 'Content Sections') => $backUrl,
                'Election Results' => '',
            ],
            'backUrl' => $backUrl,
            'showChart' => $showChart,
        ])->header('Cache-Control', 'private, no-store');
    }

    private function exportResults(array $data)
    {
        $section = $data['read'];
        $results = $data['results'];
        $name = $section->fieldLang()?->name ?? $section->slug;
        $closedAt = $data['closedAt']?->format('Y-m-d H:i:s') ?? 'Not recorded';

        return response()->streamDownload(function () use ($results, $name, $closedAt) {
            $output = fopen('php://output', 'wb');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Election', 'Closed At', 'Time Zone', 'Candidate', 'Votes', 'Percentage', 'Total Company Votes'], escape: '');

            $rows = $results['candidates']->isEmpty() ? [null] : $results['candidates'];
            foreach ($rows as $row) {
                $candidate = $row['candidate'] ?? null;
                $votes = $row['votes'] ?? null;
                $percentage = $votes === null ? '' : number_format($results['total'] ? $votes / $results['total'] * 100 : 0, 1).'%';
                fputcsv($output, [
                    $this->csvText($name),
                    $closedAt,
                    'WIB',
                    $this->csvText($candidate?->fieldLang()?->title ?? $candidate?->slug ?? ''),
                    $votes,
                    $percentage,
                    $results['total'],
                ], escape: '');
            }
            fclose($output);
        }, 'election-results-'.$section->id.'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function csvText(string $value): string
    {
        return preg_match('/^[\x00-\x20]*[=+@-]|^[\t\r\n]/', $value) ? "'".$value : $value;
    }
}
