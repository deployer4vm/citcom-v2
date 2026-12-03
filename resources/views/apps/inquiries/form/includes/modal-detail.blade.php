{{-- modal detail --}}
@foreach ($data['forms'] as $item)    
<div class="modal fade" id="modal-detail-{{ $item['id'] }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    @lang('global.button.detail')
                </h5>
                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close"><i class="fi fi-rr-cross-small"></i></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        @foreach ($data['fields'] as $keyF => $field)
                        <tr>
                            <th style="width: 240px;">{{ $field->fieldLang()['label'] }}</th>
                            <td>: {!! isset($item['fields'][$field['name']]) ? $item['fields'][$field['name']] : '-' !!}</td>
                        </tr>
                        @endforeach
                    </thead>
                </table>
            </div>
            <div class="modal-footer">
                @if (isset($item['fields']['email']))
                <a href="mailto:{{ $item['fields']['email'] }}?subject={{ !empty($item['fields']['subject']) ? $item['fields']['subject'] :  $data['inquiry']->fieldLang()['name'] }}"
                    class="btn btn-primary w-icon">
                    <i class="fi fi-rs-reply-all"></i>
                    <span>@lang('global.button.reply')</span>
                </a>
                @endif
                <button type="button" class="btn btn-default w-icon" data-dismiss="modal" title="@lang('global.button.close')">
                    <i class="fi fi-rr-cross-circle"></i>
                    <span>@lang('global.button.close')</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach