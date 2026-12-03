@extends('layouts.apps.layout')

@section('content')
<div class="media align-items-center py-3 mb-3">
    <img src="{{ $data['user']['avatar_src'] }}" alt="Avatar" title="Avatar" class="d-block ui-w-100 rounded-circle box-avatar">
    <div class="media-body ml-4">
        <h4 class="font-weight-bold mb-0">{!! $data['user']['name'] !!} <span class="text-muted font-weight-normal">{{ $data['user']['email'] }}</span></h4>
        <div class="text-muted mb-2">
            ROLE: 
            @if (isset($data['user']['roles']) && count($data['user']['roles']) > 0)
                @foreach ($data['user']['roles'] as $role)
                <span class="badge badge-primary">
                    {{ Str::upper($role['name']) }}
                </span>
                @endforeach
            @else
                <code>@lang('user.table.label.no_role')</code>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table class="table user-view-table m-0">
                    <tbody>
                        <tr>
                            <td>@lang('user.data.field_name.name')</td>
                            <td>: {{ $data['user']['name'] }}</td>
                        </tr>
                        <tr>
                            <td>@lang('user.data.field_name.email')</td>
                            <td>: 
                                <a href="mailto:{{ $data['user']['email'] }}">{{ $data['user']['email'] }}</a>
                                <i class="fi fi-rr-{{ $data['user']['email_verified'] ? 'check text-success' : 'cross-small text-danger'}}"
                                title="{{ $data['user']['email_verified'] ? __('user.data.field_name.email_verified_label.1', [
                                    'date' => $data['user']['email_verified_at']->format('d F Y (H:i A)')
                                ]) : __('user.data.field_name.email_verified_label.0') }}"></i>
                            </td>
                        </tr>
                        <tr>
                            <td>@lang('user.data.field_name.username')</td>
                            <td>: {{ $data['user']['username'] }}</td>
                        </tr>
                        <tr>
                            <td>@lang('user.data.field_name.phone')</td>
                            <td>: {{ $data['user']['phone'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>@lang('global.table.column_name.status')</td>
                            <td>: 
                                <span class="badge badge-{{ $data['user']['active'] ? 'success' : 'secondary' }}">
                                    {{ __('global.label.active.'.$data['user']['active']) }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <hr class="border-light m-0">
            <div class="card-body">
                <h5>@lang('user.profile.name')</h5>
                <table class="table user-view-table m-0">
                    <tbody>
                        <tr>
                            <td>@lang('user.profile.data.field_name.gender')</td>
                            <td>: @lang('user.profile.data.label.gender_'.$data['user']['profile']['gender'])</td>
                        </tr>
                        <tr>
                            <td>@lang('user.profile.data.field_name.date_of_birth')</td>
                            <td>: {{ $data['user']['profile']['date_of_birth'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>@lang('user.profile.data.field_name.address')</td>
                            <td>: {{ $data['user']['profile']['address'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>@lang('user.profile.data.field_name.postal_code')</td>
                            <td>: {{ $data['user']['profile']['postal_code'] ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        @if ($data['user']['profile']['social_media'] && is_array($data['user']['profile']['social_media'])) 
        <div class="card">
            <h6 class="card-header">@lang('user.profile.data.field_name.social_media')</h6>
            <div class="card-body">
                @foreach ($data['user']['profile']['social_media'] as $key => $item)
                <div class="media align-items-center">
                    <i class="{{ config('cmsConfig.module.user.profile.social_media.'.$key)['icon'] }}"></i>
                    <div class="media-body flex-truncate ml-3">
                        <a href="{{ $item }}" target="_blank">
                            {{ config('cmsConfig.module.user.profile.social_media.'.$key)['caption'] }}
                        </a>
                        <div class="text-muted small text-truncate">
                            {{ $item }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <h6 class="card-header">@lang('user.session.data.name')</h6>
            @isset($data['user']['session'])
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="text-muted">@lang('user.session.data.field_name.ip_address')</div>
                    <div>{{ $data['user']['session']['ip_address'] }}</div>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="text-muted">@lang('user.session.data.field_name.first_access')</div>
                    <div>{{ $data['user']['session']['first_access'] }}</div>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="text-muted">@lang('user.session.data.field_name.last_login')</div>
                    <div>{{ $data['user']['session']['last_login'] }}</div>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="text-muted">@lang('user.session.data.field_name.last_activity')</div>
                    <div>{{ $data['user']['session']['last_activity'] }}</div>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="text-muted">@lang('user.session.data.field_name.last_seen')</div>
                    <div>{{ $data['user']['session']['last_seen'] }}</div>
                </li>
            </ul>
            @else
            <div class="text-center mb-4">
                <i>
                    <strong class="text-muted">
                        ! @lang('global.data.empty', [
                            'attribute' => __('user.session.data.name')
                        ]) !
                    </strong>
                </i>
            </div>
            @endisset
        </div>

        <div class="card">
            <h6 class="card-header">@lang('user.log.label.last_log')</h6>
            <div class="card-body">
                @forelse ($data['logs'] as $item)
                <div class="media pb-1 mb-3">
                    <div class="ui-feed-icon-container">
                        <button type="button" class="btn icon-btn btn-sm btn-{{ $item['attribute']['color'] }}">
                            <i class="{{ $item['attribute']['icon'] }}"></i>
                        </button>
                    </div>
                    <div class="media-body align-self-center ml-3">
                        <a href="javascript:void(0)">
                            {{ ucwords(Str::replace('_', ' ', $item['section'])) }} ({{ ucwords(Str::replace('_', ' ', $item['subsection'])) }})
                        </strong>
                        <div class="text-muted small">{{ $item['created_at']->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <div class="text-center">
                    <i>
                        <strong class="text-muted">
                            ! @lang('global.data.empty', [
                                'attribute' => __('user.log.name')
                            ]) !
                        </strong>
                    </i>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection