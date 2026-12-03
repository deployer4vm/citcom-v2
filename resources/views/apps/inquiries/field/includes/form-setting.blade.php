<div class="card">
    <h5 class="card-header my-2">
        @lang('global.label.setting')
    </h5>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- publish --}}
        <div class="form-group row">
            <div class="col-md-2 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('global.label.publish.1')
                </label>
            </div>
            <div class="col-md-10">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="publish" type="checkbox" name="publish" value="1"
                        {{ !isset($data['field']) ? (old('publish') ? 'checked' : 'checked') : (old('publish', $data['field']['publish']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="publish">@lang('global.label.optional.1')</label>
                </div>
            </div>
        </div>
        @role('webdev|super')
        {{-- locked --}}
        <div class="form-group row">
            <div class="col-md-2 text-md-right">
                <label class="col-form-label text-sm-right">
                    @lang('global.form.input_caption.locked')
                </label>
            </div>
            <div class="col-md-10">
                <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" id="locked" type="checkbox" name="locked" value="1"
                        {{ !isset($data['field']) ? (old('locked') ? 'checked' : '') : (old('locked', $data['field']['locked']) ? 'checked' : '') }}>
                    <label class="custom-control-label" for="locked">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.locked')</small>
            </div>
        </div>
        @else
        <input type="hidden" name="locked" value="{{ !isset($data['field']) ? 0 : $data['field']['locked'] }}">
        @endrole
    </div>
</div>