<div class="col-md-6">
    <div class="card mb-4">
        <h6 class="card-header">@lang('inquiry.label.latest_form')</h6>
        <div class="card-body">
            @forelse ($latest as $item)
            @php
                $getValue = array_values($item['fields']);
            @endphp
            <div class="media pb-1 mb-3">
                <img src="{{ asset(config('cmsConfig.system.file.avatar.file')) }}" class="d-block ui-w-40 rounded-circle box-avatar" alt="Avatar">
                <div class="media-body ml-3">
                    <a href="javascript:void(0)">
                        {{ $getValue[0] }}
                    </a>
                    <span class="text-muted">@lang('inquiry.label.send_on')</span>
                    <a href="javascript:void(0)">{{ $item['inquiry']->fieldLang()['name'] }}</a>
                    <p class="my-1">
                        {{ Str::limit($getValue[count($getValue)-1], 40) }}
                    </p>
                    <div class="clearfix">
                        <a href="{{ route('inquiry.form.list', ['inquiryId' => $item['id']]) }}" class="float-right text-lightest small" title="@lang('global.label.read.'.($item['read_at'] ? 1 : 0))">
                            <i class="{{ $item['read_at'] ? 'fi fi-rr-eye text-success' : 'fi fi-rr-eye-crossed text-danger' }}"></i>
                        </a>
                        <span class="float-left text-muted small">
                            {{ $item['submit_time']->diffForHumans() }}
                        </span>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center">
                <i>
                    <strong class="text-muted">
                        ! @lang('global.data.empty', [
                            'attribute' => __('inquiry.inquiry_form.data.name')
                        ]) !
                    </strong>
                </i>
            </div>
            @endforelse
        </div>
        <a href="{{ route('inquiry.list') }}" class="card-footer d-block text-center text-body small font-weight-semibold"
            title="@lang('global.label.show_more')">
            @lang('global.label.show_more')
        </a>
    </div>
</div>