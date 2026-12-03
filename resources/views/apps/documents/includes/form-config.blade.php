<div class="card overflow-hidden hide-form">
    <h5 class="card-header my-2">
        @lang('global.label.config')
    </h5>
    <hr class="border-light m-0">

    <div class="row no-gutters row-bordered row-border-light">
        <div class="col-md-3 pt-0">
            <div class="list-group list-group-flush account-settings-links">
                <a class="list-group-item list-group-item-action active" data-toggle="list" href="#config-default"
                    title="Default">
                    Default
                </a>
                <a class="list-group-item list-group-item-action" data-toggle="list" href="#config-file" title="Files">
                    Files
                </a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content">
                {{-- default --}}
                <div class="tab-pane fade show active" id="config-default">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- description --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('document.data.field_name.config.show_description')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $descriptionChecked = old('config.show_description')
                                            ? old('config.show_description')
                                            : 'checked';
                                    @endphp
                                    <input class="custom-control-input" id="show_description" type="checkbox"
                                        name="config[show_description]" value="1"
                                        {{ !isset($data['document']) ? $descriptionChecked : (old('config.show_description', $data['document']['config']['show_description']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_description">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- cover --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('document.data.field_name.config.show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $coverChecked = old('config.show_cover') ? old('config.show_cover') : 'checked';
                                    @endphp
                                    <input class="custom-control-input" id="show_cover" type="checkbox"
                                        name="config[show_cover]" value="1"
                                        {{ !isset($data['document']) ? $coverChecked : (old('config.show_cover', $data['document']['config']['show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- banner --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('document.data.field_name.config.show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $bannerChecked = old('config.show_banner') ? old('config.show_banner') : '';
                                    @endphp
                                    <input class="custom-control-input" id="show_banner" type="checkbox"
                                        name="config[show_banner]" value="1"
                                        {{ !isset($data['document']) ? $bannerChecked : (old('config.show_banner', $data['document']['config']['show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('document.data.field_name.config.show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $custFieldChecked = old('config.show_custom_field')
                                            ? old('config.show_custom_field')
                                            : '';
                                    @endphp
                                    <input class="custom-control-input" id="show_custom_field" type="checkbox"
                                        name="config[show_custom_field]" value="1"
                                        {{ !isset($data['document']) ? $custFieldChecked : (old('config.show_custom_field', $data['document']['config']['show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label"
                                        for="show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- file --}}
                <div class="tab-pane fade" id="config-file">
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label class="form-label">Selected</label>
                                <div class="custom-control custom-checkbox">
                                    @php
                                        $descriptionChecked = old('config_file_selected')
                                            ? old('config_file_selected')
                                            : false;
                                    @endphp
                                    <input class="custom-control-input" id="config_file_selected" type="checkbox"
                                        name="config_file_selected" value="1"
                                        {{ !isset($data['document']) ? $descriptionChecked : (old('config_file_selected', $data['document']['config']['file_selected']) ? 'checked' : '') }}>
                                    <label class="custom-control-label"
                                        for="config_file_selected">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- ==================================== --}}
                            <div class="form-group col-md-4 hide-form">
                                <label class="form-label">File Limit</label>
                                <input type="number" class="form-control text-bolder" name="config_file_limit"
                                    value="{{ !isset($data['document']) ? old('config_file_limit', 12) : old('config_file_limit', $data['document']['config']['file_limit']) }}">
                            </div>
                            <div class="form-group col-md-12 hide-form">
                                <label class="form-label">File Order By</label>
                                <div class="input-group">
                                    <select class="form-control text-bolder mx-1" name="config_file_order_by"
                                        data-style="btn-default">
                                        @foreach (config('cmsConfig.module.document.ordering.field') as $key => $value)
                                            <option value="{{ $key }}"
                                                {{ !isset($data['document']) ? (old('config.file_order_by', 'position') == '' . $key . '' ? 'selected' : '') : (old('config.file_order_by', $data['document']['config']['file_order_by']) == '' . $key . '' ? 'selected' : '') }}>
                                                {{ $value }}
                                            </option>
                                        @endforeach

                                    </select>
                                    <select class="form-control text-bolder mx-1" name="config_file_order_type"
                                        data-style="btn-default">
                                        @foreach (config('cmsConfig.system.filter.ordering') as $key => $value)
                                            <option value="{{ $key }}"
                                                {{ !isset($data['page']) ? (old('config.child_order_type', 'ASC') == '' . $key . '' ? 'selected' : '') : (old('config.child_order_type', $data['page']['config']['child_order_type']) == '' . $key . '' ? 'selected' : '') }}>
                                                {{ $value }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
