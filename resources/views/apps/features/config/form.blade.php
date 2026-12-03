@extends('layouts.apps.layout')

@section('styles')
@yield('styles')
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-10 col-md-10">

        <div class="card overflow-hidden">
            <div class="row no-gutters row-bordered row-border-light">
                <div class="col-md-3 pt-0">
                    <div class="list-group list-group-flush account-settings-links">
                        @foreach ($data['groups'] as $item)
                        <a class="list-group-item list-group-item-action {{ request()->segment(4) == $item['group'] ? 'active' : '' }}" 
                            href="{{ route('feature.config.form', ['group' => $item['group']]) }}" title="@lang('feature.config.form.tab.'.$item['group'])">
                            @lang('feature.config.form.tab.'.$item['group'])
                        </a>
                        @endforeach
                        @role('webdev|super')
                        <a class="list-group-item list-group-item-action {{ request()->segment(4) == 'system' ? 'active' : '' }}" 
                            href="{{ route('feature.config.form', ['group' => 'system']) }}" title="@lang('feature.config.form.tab.system')">
                            @lang('feature.config.form.tab.system')
                        </a>
                        @endrole
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="tab-content">
                        @yield('componen-content')
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
@yield('scripts')
@endsection

@section('jsbody')
@yield('jsbody')
@endsection