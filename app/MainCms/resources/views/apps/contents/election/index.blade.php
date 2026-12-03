@extends('layouts.apps.layout')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="h4 mb-2">Elections</h1>
        <p class="mb-0">Manage candidates and view election results. Each approved company has one vote per election.</p>
    </div>
    <div class="card-body">
        <p>Voting takes place on the candidate page using an account linked to an approved company. Results become available after voting closes.</p>
        <div class="table-responsive">
            <table class="table">
                <caption>Election schedule and actions</caption>
                <thead><tr><th scope="col">Election</th><th scope="col">Voting period ({{ config('app.timezone') }})</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    @forelse ($data['elections'] as $item)
                        <tr>
                            <th scope="row">{{ $item->fieldLang()?->name ?? $item->slug }}</th>
                            <td>
                                <div>Start: {{ $item->election_starts_at?->format('d M Y H:i') ?? 'Not set' }}</div>
                                <div>End: {{ $item->election_ends_at?->format('d M Y H:i') ?? 'Not set' }}</div>
                            </td>
                            <td>
                                @include('apps.contents.section.includes.election-actions')
                                @can('content_post')
                                    <a class="btn btn-sm btn-default mt-2" href="{{ route('content.section.post.list', ['sectionId' => $item->id]) }}">Manage candidates</a>
                                @endcan
                                @can('content_section_update')
                                    <a class="btn btn-sm btn-default mt-2" href="{{ route('content.section.edit', ['id' => $item->id]) }}">Election settings</a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No elections yet. Enable election mode on a Content Section to add one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $data['elections']->links() }}
        <a href="{{ route('content.section.list') }}" class="btn btn-outline-main">Manage Content Sections</a>
    </div>
</div>
@endsection
