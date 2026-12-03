@extends('layouts.apps.layout')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="h4 mb-2">{{ $data['read']->fieldLang()?->name ?? __('election.title') }}</h1>
        <p class="mb-0">{{ __('election.states.'.$data['state']) }}</p>
    </div>
    <div class="card-body">
        <div class="mb-4">
            @if ($data['read']->publish && (int) $data['read']->approval === 1 && $data['read']->detail)
                <a href="{{ route('content.election.show', ['section' => $data['read']->id]) }}" class="btn btn-outline-main mb-2">View candidates &amp; vote</a>
            @endif
            <p class="mb-0">Admins manage elections here. To vote, use an account linked to an approved company on the candidate page. Each company can vote once per election.</p>
        </div>
        @if ($data['state'] !== 'closed')
            <div class="alert alert-info" role="status">
                <strong>Results are not available yet.</strong>
                <p class="mb-0">The candidate tally and percentages will appear here after voting closes, at the scheduled end time or when the election status is set to Closed.</p>
            </div>
        @else
            <p class="font-weight-bold">{{ __('election.total_votes', ['total' => $data['results']['total']]) }}</p>
            <div class="table-responsive">
                <table class="table">
                    <caption>@lang('election.results')</caption>
                    <thead><tr><th scope="col">@lang('election.candidate')</th><th scope="col">@lang('election.votes')</th><th scope="col">@lang('election.percentage')</th></tr></thead>
                    <tbody>
                        @foreach ($data['results']['candidates'] as $row)
                            <tr>
                                <th scope="row">{{ $row['candidate']->fieldLang()?->title ?? $row['candidate']->slug }}</th>
                                <td>{{ $row['votes'] }}</td>
                                <td>{{ number_format($data['results']['total'] ? $row['votes'] / $data['results']['total'] * 100 : 0, 1) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        <a href="{{ route('content.section.list') }}" class="btn btn-default mt-3">@lang('election.back')</a>
        @can('feature')
            <a href="{{ route('feature.elections') }}" class="btn btn-outline-main mt-3">Back to Elections</a>
        @endcan
    </div>
</div>
@endsection
