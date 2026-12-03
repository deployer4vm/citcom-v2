@php
    $checkCustomField = auth()->user()->hasRole('webdev|super');
@endphp
@if ($checkCustomField)
    <div class="card">
        <div class="card-header">
            <h5 class="my-2">
                @lang('global.label.custom_field')
            </h5>
            @role('webdev|super')
                <div class="box-btn">
                    <button id="add_field" type="button" class="btn btn-sm btn-dark w-icon">
                        <i class="fi fi-rr-add"></i>
                        <span>Field</span>
                    </button>
                </div>
            @endrole
        </div>
        <hr class="border-light m-0">

        <div class="card-body" id="list_field">
            @if (isset($data['member']) && $data['member']['custom_fields'])
                @foreach ($data['member']['custom_fields'] as $key => $val)
                    <div class="form-group num-list" id="delete-{{ $key }}">
                        <label class="form-label">Field</label>
                        <div class="input-group">
                            <input type="text" class="form-control text-bolder" name="cf_name[]" placeholder="name"
                                value="{{ $key }}"
                                {{ !auth()->user()->hasRole('webdev|super') ? 'readonly' : '' }}>
                            <span class="input-group-append">
                                <button class="btn btn-danger" type="button" id="remove_field"
                                    data-id="{{ $key }}"><i class="fi fi-rr-cross"></i></button>
                            </span>
                        </div>
                        <textarea class="form-control text-bolder mt-2" name="cf_value[]" placeholder="value">{{ $val }}</textarea>
                        <hr class="border-light">
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endif
