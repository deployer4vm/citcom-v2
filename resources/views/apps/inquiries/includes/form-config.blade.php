<div class="card overflow-hidden">
    <h5 class="card-header my-2">
        @lang('global.label.config')
    </h5>
    <hr class="border-light m-0">

    <div class="row no-gutters row-bordered row-border-light">
        <div class="col-md-3 pt-0">
            <div class="list-group list-group-flush account-settings-links">
                @role('webdev|super')
                <a class="list-group-item list-group-item-action active" data-toggle="list" href="#config-default" title="Default">
                    Default
                </a>
                @endrole
                <a class="list-group-item list-group-item-action {{ !auth()->user()->hasRole('webdev|super') ? 'active' : '' }}" data-toggle="list" href="#config-form" title="@lang('inquiry.inquiry_form.data.name')">
                    @lang('inquiry.inquiry_form.data.name')
                </a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content">
                {{-- default --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') ? 'hide-form' :'show active' }}" id="config-default">
                   <div class="card-body">
                        <div class="form-row">
                            {{-- body --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('inquiry.data.field_name.config.show_body')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_body" type="checkbox" name="config[show_body]" value="1" 
                                        {{ !isset($data['inquiry']) ? (old('config.show_body') ? 'checked' : 'checked') : (old('config.show_body', $data['inquiry']['config']['show_body']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_body">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- after_body --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('inquiry.data.field_name.config.show_after_body')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_after_body" type="checkbox" name="config[show_after_body]" value="1" 
                                        {{ !isset($data['inquiry']) ? (old('config.show_after_body') ? 'checked' : '') : (old('config.show_after_body', $data['inquiry']['config']['show_after_body']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_after_body">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- send mail sender --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('inquiry.data.field_name.config.send_mail_sender')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="send_mail_sender" type="checkbox" name="config[send_mail_sender]" value="1" 
                                        {{ !isset($data['inquiry']) ? (old('config.send_mail_sender') ? 'checked' : '') : (old('config.send_mail_sender', $data['inquiry']['config']['send_mail_sender']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="send_mail_sender">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- cover --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('inquiry.data.field_name.config.show_cover')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_cover" type="checkbox" name="config[show_cover]" value="1" 
                                        {{ !isset($data['inquiry']) ? (old('config.show_cover') ? 'checked' : '') : (old('config.show_cover', $data['inquiry']['config']['show_cover']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_cover">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- banner --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('inquiry.data.field_name.config.show_banner')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_banner" type="checkbox" name="config[show_banner]" value="1" 
                                        {{ !isset($data['inquiry']) ? (old('config.show_banner') ? 'checked' : '') : (old('config.show_banner', $data['inquiry']['config']['show_banner']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_banner">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- custom field --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('inquiry.data.field_name.config.show_custom_field')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_custom_field" type="checkbox" name="config[show_custom_field]" value="1" 
                                        {{ !isset($data['inquiry']) ? (old('config.show_custom_field') ? 'checked' : '') : (old('config.show_custom_field', $data['inquiry']['config']['show_custom_field']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_custom_field">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
                {{-- form --}}
                <div class="tab-pane fade {{ !auth()->user()->hasRole('webdev|super') ? 'show active' : '' }}" id="config-form">
                    <div class="card-body">
                        <div class="form-row">
                            {{-- form --}}
                            <div class="form-group col-md-4">
                                <label class="form-label">@lang('inquiry.data.field_name.config.show_form')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_form" type="checkbox" name="config[show_form]" value="1" 
                                        {{ !isset($data['inquiry']) ? (old('config.show_form') ? 'checked' : '') : (old('config.show_form', $data['inquiry']['config']['show_form']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_form">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- form recaptcha  --}}
                            <div class="form-group col-md-4 checked-form">
                                <label class="form-label">@lang('inquiry.data.field_name.config.form_validation_recaptcha')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="form_validation_recaptcha" type="checkbox" name="config[form_validation_recaptcha]" value="1" 
                                        {{ !isset($data['inquiry']) ? (old('config.form_validation_recaptcha') ? 'checked' : '') : (old('config.form_validation_recaptcha', $data['inquiry']['config']['form_validation_recaptcha']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="form_validation_recaptcha">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- lock form  --}}
                            <div class="form-group col-md-4 checked-form">
                                <label class="form-label">@lang('inquiry.data.field_name.config.lock_form')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="lock_form" type="checkbox" name="config[lock_form]" value="1" 
                                        {{ !isset($data['inquiry']) ? (old('config.lock_form') ? 'checked' : 'checked') : (old('config.lock_form', $data['inquiry']['config']['lock_form']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="lock_form">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- lock form minute  --}}
                            <div class="form-group col-md-4 checked-form">
                                <label class="form-label">@lang('inquiry.data.field_name.config.lock_form_minute')</label>
                                <div class="input-group m-input-group">
                                    <input type="number" class="form-control form-control-sm m-input" name="config[lock_form_minute]"
                                        value="{{ !isset($data['inquiry']) ? old('config.lock_form_minute', 120) : old('config.lock_form_minute', $data['inquiry']['config']['lock_form_minute']) }}"
                                        placeholder="@lang('inquiry.form.input_description.config.lock_form_minute')">
                                    <div class="input-group-append"><span class="input-group-text"><i class="fi fi-rr-clock"></i></span></div>
                                </div>
                            </div>
                        </div>
                        <hr class="border-light">
                        <div class="form-row">
                            {{-- map --}}
                            <div class="form-group col-md-2">
                                <label class="form-label">@lang('inquiry.data.field_name.config.show_map')</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_map" type="checkbox" name="config[show_map]" value="1" 
                                        {{ !isset($data['inquiry']) ? (old('config.show_map') ? 'checked' : '') : (old('config.show_map', $data['inquiry']['config']['show_map']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_map">@lang('global.label.optional.1')</label>
                                </div>
                            </div>
                            {{-- coordinate  --}}
                            <div class="form-group col-md-10 checked-map">
                                <label class="form-label">@lang('inquiry.form.input_caption.coordinate')</label>
                                <div class="input-group">
                                    <input type="text" class="form-control text-bolder" name="config[map_longitude]"
                                        value="{{ !isset($data['inquiry']) ? old('config.map_longitude') : old('config.map_longitude', $data['inquiry']['config']['map_longitude']) }}"
                                        placeholder="@lang('inquiry.form.input_description.config.map_longitude')">
                                    <input type="text" class="form-control text-bolder" name="config[map_latitude]"
                                        value="{{ !isset($data['inquiry']) ? old('config.map_latitude') : old('config.map_latitude', $data['inquiry']['config']['map_latitude']) }}"
                                        placeholder="@lang('inquiry.form.input_description.config.map_latitude')">
                                </div>
                            </div>
                            {{-- googlemap key  --}}
                            <div class="form-group col-md-12 checked-map">
                                <label class="form-label">@lang('inquiry.data.field_name.config.googlemap_key')</label>
                                <div class="input-group">
                                    <input type="text" class="form-control text-bolder" name="config[googlemap_key]" 
                                        value="{{ !isset($data['inquiry']) ? old('config.googlemap_key') :
                                        old('config.googlemap_key', $data['inquiry']['config']['googlemap_key']) }}" 
                                        placeholder="@lang('inquiry.form.input_description.config.googlemap_key')">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>