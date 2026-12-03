
@props([
    'data' => null,
    'default' => [],
])

<div class="card overflow-hidden hide-form">
    <h5 class="card-header my-2">
        @lang('global.label.config')
    </h5>
    <hr class="border-light m-0">

    <div class="no-gutters row-bordered row-border-light">
        <div class="tab-content">
            {{-- default --}}
            <div class="tab-pane fade show active" id="config-default">
                <div class="card-body">
                    <div class="form-row">
                        {{-- title --}}
                        <div class="form-group col-md-4">
                            <label class="form-label">@lang('document.file.column_name.config.show_title')</label>
                            <div class="custom-control custom-checkbox">
                                @php
                                    $titleChecked = !empty($default['file_show_title']) ? $default['file_show_title'] : '';
                                @endphp
                                <input class="custom-control-input" id="show_title" type="checkbox"
                                    name="config[show_title]" value="1"
                                    {{ !isset($data) ? $titleChecked : (old('config.show_title', $data['show_title']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="show_title">@lang('global.label.optional.1')</label>
                            </div>
                        </div>
                        {{-- description --}}
                        <div class="form-group col-md-4">
                            <label class="form-label">@lang('document.file.column_name.config.show_description')</label>
                            <div class="custom-control custom-checkbox">
                                @php
                                    $descriptionChecked = !empty($default['file_show_description']) ? $default['file_show_description'] : '';
                                @endphp
                                <input class="custom-control-input" id="show_description" type="checkbox"
                                    name="config[show_description]" value="1"
                                    {{ !isset($data) ? $descriptionChecked : (old('config.show_description', $data['show_description']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="show_description">@lang('global.label.optional.1')</label>
                            </div>
                        </div>
                        {{-- cover --}}
                        <div class="form-group col-md-4">
                            <label class="form-label">@lang('document.file.column_name.config.show_cover')</label>
                            <div class="custom-control custom-checkbox">
                                @php
                                    $coverChecked = !empty($default['file_show_cover']) ? $default['file_show_cover'] : '';
                                @endphp
                                <input class="custom-control-input" id="show_cover" type="checkbox"
                                    name="config[show_cover]" value="1"
                                    {{ !isset($data) ? $coverChecked : (old('config.show_cover', $data['show_cover']) ? 'checked' : '') }}>
                                <label class="custom-control-label" for="show_cover">@lang('global.label.optional.1')</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
