<!-- Modal Type -->
<div class="modal fade" id="modals-type">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    @lang('inquiry.form.label.select_type')
                </h5>
                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close"><i class="fi fi-rr-cross-small"></i></button>
            </div>
            <div class="modal-body d-flex justify-content-center">
                <div class="row">
                @foreach (config('cmsConfig.module.inquiry.field_type') as $key => $value)
                <div class="col-md-12 mb-2">
                    <a href="{{ route('inquiry.field.create', ['inquiryId' => $data['inquiry']['id'], 'type' => $key]) }}" 
                        class="btn btn-outline-{{ $value['color'] }} w-icon" title="{{ $value['caption'] }}"
                        style="width: 100%;">
                        <i class="{{ $value['icon'] }}"></i>
                        <span>{{ $value['caption'] }}</span>
                    </a>
                </div>
                @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default w-icon" data-dismiss="modal" title="@lang('global.button.close')">
                    <i class="fi fi-rr-cross-circle"></i> <span>@lang('global.button.close')</span>
                </button>
            </div>
        </div>
    </div>
</div>