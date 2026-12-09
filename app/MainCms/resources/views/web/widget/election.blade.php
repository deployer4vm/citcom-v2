{{-- do not delete this file --}}
@php
    $section = data_get($widget, 'module.section');
@endphp

@if ($section?->election_enabled && $section->publish && (int) $section->approval === 1 &&
    $section->detail && ($section->public || auth()->check()) &&
    config('cmsConfig.module.content.active_childs.section'))
@php
    $election = app(\App\MainCms\Services\ContentElection::class);
    $state = $election->state($section);
    $candidates = $state === 'draft' ? collect() : $election->candidates($section)
        ->orderBy('position')->orderBy('id')->get();
@endphp

@include('web.contents.election.overview', [
    'overviewId' => 'election-widget-'.($widget['id'] ?? $section->id),
    'showElectionLink' => true,
])
@endif
