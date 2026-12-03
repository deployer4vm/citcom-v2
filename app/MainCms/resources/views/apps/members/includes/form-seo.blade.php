<div class="card">
    <h5 class="card-header my-2">
        @lang('global.label.seo')
    </h5>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- meta title --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('global.form.input_caption.meta_title')
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" name="seo[meta_title]"
                    value="{{ !isset($data['member'])
                        ? old('seo.meta_title')
                        : old('seo.meta_title', $data['member']['seo']['meta_title']) }}"
                    placeholder="@lang('global.form.input_description.meta_title')">
            </div>
        </div>
        {{-- meta description --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('global.form.input_caption.meta_description')
            </label>
            <div class="col-sm-10">
                <textarea class="form-control text-bolder" name="seo[meta_description]" placeholder="@lang('global.form.input_description.meta_description')">{{ !isset($data['member']) ? old('seo.meta_description') : old('seo.meta_description', $data['member']['seo']['meta_description']) }}</textarea>
            </div>
        </div>
        {{-- meta keywords --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('global.form.input_caption.meta_keywords')
            </label>
            <div class="col-sm-10">
                <input class="form-control text-bolder" name="seo[meta_keywords]" data-role="tagsinput"
                    value="{{ !isset($data['member'])
                        ? old('seo.meta_keywords')
                        : old('seo.meta_keywords', $data['member']['seo']['meta_keywords']) }}"
                    placeholder="">
                <small class="form-text">@lang('global.label.separated_comma')</small>
            </div>
        </div>
    </div>
</div>
