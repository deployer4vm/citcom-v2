<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('global.form.name_attribute', [
                'attribute' => __('member.name'),
            ])
        </h5>
    </div>
    <hr class="border-light m-0">

    <div class="card-body">
        @if (config('cmsConfig.system.language.multiple'))
            <div class="form-group row">
                <div class="col-md-2 text-md-right">
                    <label class="col-form-label text-sm-right">
                        @lang('global.form.input_caption.multiple_lang')
                    </label>
                </div>
                <div class="col-md-10">
                    <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" id="multiple_lang" type="checkbox" name="multiple_lang"
                            value="1"
                            {{ isset($data['member']) ? ($data['member']['multiple_lang'] ? 'checked' : '') : '' }}>
                        <label class="custom-control-label" for="multiple_lang"></label>
                    </div>
                    <small class="form-text">@lang('global.form.input_description.multiple_lang')</small>
                </div>
            </div>
        @endif

        @include('components.lang-tabs')
        <div class="tab-content">

            @foreach ($data['languages'] as $key => $item)
                <div class="tab-pane fade {{ $key == app()->getLocale() ? 'show active' : '' }}"
                    id="{{ $key }}_tab">
                    @if (count($data['languages']) > 1)
                        <h5 class="text-center font-weight-semibold tab_lang">
                            @lang('global.label.language') : <b class="text-main">{{ $item['name'] }}</b>
                        </h5>
                    @endif


                    @if ($key == app()->getLocale())
                        {{-- company name --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.company_name')
                                @if ($key == app()->getLocale())
                                    <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                                @endif
                            </label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control text-bolder convert_slug" name="company_name"
                                    value="{{ !isset($data['member']) ? old('company_name') : old('company_name', $data['member']['company_name']) }}"
                                    placeholder="@lang('member.data.field_name.company_name')" autofocus>
                                @include('components.field-error', ['field' => 'company_name'])
                            </div>
                        </div>
                        {{-- company type --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.company_type')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <select name="company_type" class="form-control select2">
                                    <option value="" selected>-- @lang('global.label.select') --</option>
                                    @foreach (config('cmsConfig.module.member.company_type') as $item)
                                        <option value="{{ $item }}"
                                            {{ !isset($data['member']) ? (old('company_type') == $item ? 'selected' : '') : (old('company_type', $data['member']['company_type']) == $item ? 'selected' : '') }}>
                                            {{ $item }}
                                        </option>
                                    @endforeach
                                </select>
                                @include('components.field-error', ['field' => 'company_type'])
                            </div>
                        </div>
                        {{-- slug --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('global.form.input_caption.slug')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            {{ url('/') . '/member/' }}
                                        </span>
                                    </div>
                                    <input type="text" class="form-control text-bolder slug_spot" name="slug"
                                        value="{{ !isset($data['member']) ? old('slug') : old('slug', $data['member']['slug']) }}"
                                        placeholder="@lang('global.form.input_description.slug_placeholder')">
                                </div>
                                @include('components.field-error', ['field' => 'slug'])
                                <small class="form-text">@lang('global.form.input_description.slug')</small>
                                {{-- @if (isset($data['member']))
                                    <p><a target="_blank"
                                            href="{{ route('member.fe.read', ['slugPost' => $data['member']['slug']]) }}">{{ url('/') . '/member/' . $data['member']['slug'] }}</a>
                                    </p>
                                @endif --}}
                            </div>
                        </div>
                        {{-- business cores --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.business_cores')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <select name="industry_id[]" class="form-control select2" multiple>
                                    @foreach ($data['industries'] as $item)
                                        <option value="{{ $item['id'] }}"
                                            {{ isset($data['member']) && $data['member']['industry_id']
                                                ? (in_array($item['id'], $data['member']->industry()->pluck('industry_id')->toArray())
                                                    ? 'selected'
                                                    : '')
                                                : (in_array($item['id'], old('industry_id', []))
                                                    ? 'selected'
                                                    : '') }}>
                                            {!! $item->fieldLang()['name'] !!}
                                        </option>
                                    @endforeach
                                </select>
                                @include('components.field-error', ['field' => 'industry_id'])
                            </div>
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_industry" type="checkbox"
                                        name="config[show_industry]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_industry') ? 'checked' : 'checked') : (old('config.show_industry', $data['member']['config']['show_industry']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_industry"></label>
                                </div>
                            </div>
                        </div>
                    @endif
                    {{-- intro --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('member.data.field_name.intro')
                        </label>
                        <div class="col-sm-9">
                            {{-- <textarea class="form-control tiny-mce" name="intro_{{ $key }}" placeholder="@lang('member.form.input_description.intro')">{{ !isset($data['member']) ? old('intro_' . $key) : old('intro_' . $key, $data['member']->fieldLang($key, true) ? $data['member']->fieldLang($key, true)['intro'] : '') }}</textarea> --}}
                            <input type="text" class="form-control text-bolder" name="intro_{{ $key }}"
                                value="{{ !isset($data['member'])
                                    ? old('intro_' . $key)
                                    : old(
                                        'intro_' . $key,
                                        $data['member']->fieldLang($key, true) ? $data['member']->fieldLang($key, true)['intro'] : '',
                                    ) }}"
                                placeholder="@lang('member.data.field_name.intro')" autofocus>
                        </div>
                        @if ($key == app()->getLocale())
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_intro" type="checkbox"
                                        name="config[show_intro]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_intro') ? 'checked' : 'checked') : (old('config.show_intro', $data['member']['config']['show_intro']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_intro"></label>
                                </div>
                            </div>
                        @endif
                    </div>
                    {{-- description --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('member.data.field_name.description')
                        </label>
                        <div class="col-sm-9">
                            <textarea rows="10" class="form-control tiny-mce" name="description_{{ $key }}"
                                placeholder="@lang('member.form.input_description.description')">{{ !isset($data['member']) ? old('description_' . $key) : old('description_' . $key, $data['member']->fieldLang($key, true) ? $data['member']->fieldLang($key, true)['description'] : '') }}</textarea>
                        </div>
                        @if ($key == app()->getLocale())
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_description" type="checkbox"
                                        name="config[show_description]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_description') ? 'checked' : 'checked') : (old('config.show_description', $data['member']['config']['show_description']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_description"></label>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($key == app()->getLocale())
                        {{-- province --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.province_id')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <select name="province_id" id="province_id" class="form-control select2">
                                    <option value="" selected>-- @lang('global.label.select') --</option>
                                    @foreach ($data['provinces'] as $item)
                                        <option value="{{ $item['id'] }}" data-id={{ $item['id'] }}
                                            {{ !isset($data['member']) ? (old('province_id') == $item['id'] ? 'selected' : '') : (old('province_id', $data['member']['province_id']) == $item['id'] ? 'selected' : '') }}>
                                            {{ $item['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @include('components.field-error', ['field' => 'province_id'])
                            </div>
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_province" type="checkbox"
                                        name="config[show_province]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_province') ? 'checked' : 'checked') : (old('config.show_province', $data['member']['config']['show_province']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_province"></label>
                                </div>
                            </div>
                        </div>
                        {{-- city --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.city_id')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <select name="city_id" class="form-control select2" id="city_id">
                                    {{-- <option value="" selected>-- @lang('global.label.select') --</option>
                                    @foreach ($data['cities'] as $item)
                                        <option value="{{ $item['id'] }}"
                                            {{ !isset($data['member']) ? (old('city_id') == $item['id'] ? 'selected' : '') : (old('city_id', $data['member']['city_id']) == $item['id'] ? 'selected' : '') }}>
                                            {{ $item['name'] }}
                                        </option>
                                    @endforeach --}}
                                    <option value="">-- Select --</option>
                                    <option
                                        value="{{ isset($data['member']) && $data['member']['city_id'] ? $data['member']['city_id'] : (old('city_id') ? old('city_id') : '') }}"
                                        {{ (isset($data['member']) && $data['member']['city_id']) || old('city_id') ? 'selected' : '' }}>
                                        {{ isset($data['member']) && $data['member']['city'] ? $data['member']['city']->name : (old('city_name') ? old('city_name') : '') }}
                                    </option>
                                </select>
                                @include('components.field-error', ['field' => 'city_id'])
                            </div>
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_city" type="checkbox"
                                        name="config[show_city]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_city') ? 'checked' : 'checked') : (old('config.show_city', $data['member']['config']['show_city']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_city"></label>
                                </div>
                            </div>
                        </div>
                        {{-- address --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.company_address')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <textarea rows="3" class="form-control text-bolder" name="company_address" placeholder="@lang('member.data.field_name.company_address')"
                                    autofocus>{{ !isset($data['member'])
                                        ? old('company_address')
                                        : old('company_address', $data['member']['company_address']) }}</textarea>
                                @include('components.field-error', ['field' => 'company_address'])
                            </div>
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_company_address" type="checkbox"
                                        name="config[show_company_address]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_company_address') ? 'checked' : 'checked') : (old('config.show_company_address', $data['member']['config']['show_company_address']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_company_address"></label>
                                </div>
                            </div>
                        </div>
                        {{-- lat long --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                            </label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control text-bolder" name="lat"
                                    value="{{ !isset($data['member']) ? old('lat') : old('lat', $data['member']['lat']) }}"
                                    placeholder="@lang('member.data.field_name.lat')" autofocus>
                            </div>
                            <div class="col-sm-4">
                                <input type="text" class="form-control text-bolder" name="long"
                                    value="{{ !isset($data['member']) ? old('long') : old('long', $data['member']['long']) }}"
                                    placeholder="@lang('member.data.field_name.long')" autofocus>
                            </div>
                        </div>
                        {{-- company website --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.company_website')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control text-bolder" name="company_website"
                                    value="{{ !isset($data['member'])
                                        ? old('company_website')
                                        : old('company_website', $data['member']['company_website']) }}"
                                    placeholder="@lang('member.data.field_name.company_website')" autofocus>
                                @include('components.field-error', ['field' => 'company_website'])
                            </div>
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_company_website" type="checkbox"
                                        name="config[show_company_website]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_company_website') ? 'checked' : 'checked') : (old('config.show_company_website', $data['member']['config']['show_company_website']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_company_website"></label>
                                </div>
                            </div>
                        </div>
                        {{-- company email --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.company_email')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <input type="email" class="form-control text-bolder" name="company_email"
                                    value="{{ !isset($data['member']) ? old('company_email') : old('company_email', $data['member']['company_email']) }}"
                                    placeholder="@lang('member.data.field_name.company_email')" autofocus>
                                @include('components.field-error', ['field' => 'company_email'])
                            </div>
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_company_email" type="checkbox"
                                        name="config[show_company_email]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_company_email') ? 'checked' : 'checked') : (old('config.show_company_email', $data['member']['config']['show_company_email']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_company_email"></label>
                                </div>
                            </div>
                        </div>
                        {{-- company phone --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.company_phone')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control text-bolder" name="company_phone"
                                    value="{{ !isset($data['member']) ? old('company_phone') : old('company_phone', $data['member']['company_phone']) }}"
                                    placeholder="@lang('member.data.field_name.company_phone')" autofocus>
                                @include('components.field-error', ['field' => 'company_phone'])
                            </div>
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_company_phone" type="checkbox"
                                        name="config[show_company_phone]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_company_phone') ? 'checked' : 'checked') : (old('config.show_company_phone', $data['member']['config']['show_company_phone']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_company_phone"></label>
                                </div>
                            </div>
                        </div>
                        {{-- year start --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.year_start')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control text-bolder" name="year_start"
                                    value="{{ !isset($data['member']) ? old('year_start') : old('year_start', $data['member']['year_start']) }}"
                                    placeholder="@lang('member.data.field_name.year_start')" autofocus>
                                @include('components.field-error', ['field' => 'year_start'])
                            </div>
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_year_start" type="checkbox"
                                        name="config[show_year_start]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_year_start') ? 'checked' : 'checked') : (old('config.show_year_start', $data['member']['config']['show_year_start']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_year_start"></label>
                                </div>
                            </div>
                        </div>
                        {{-- number of employees --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.number_of_employees')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">

                                <select name="number_of_employees" class="form-control select2">
                                    <option value="" selected>-- @lang('global.label.select') --</option>
                                    @foreach (config('cmsConfig.module.member.employees_count') as $kn => $item)
                                        <option value="{{ $kn }}"
                                            {{ !isset($data['member']) ? (old('number_of_employees') == $kn ? 'selected' : '') : (old('number_of_employees', $data['member']['number_of_employees']) == $kn ? 'selected' : '') }}>
                                            {{ $item }}
                                        </option>
                                    @endforeach
                                </select>

                                @include('components.field-error', ['field' => 'number_of_employees'])
                            </div>
                            <div class="col-sm-1">
                                <label class="form-label">show</label>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" id="show_number_of_employees" type="checkbox"
                                        name="config[show_number_of_employees]" value="1"
                                        {{ !isset($data['member']) ? (old('config.show_number_of_employees') ? 'checked' : 'checked') : (old('config.show_number_of_employees', $data['member']['config']['show_number_of_employees']) ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="show_number_of_employees"></label>
                                </div>
                            </div>
                        </div>

                        {{-- annual revenue --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.revenue')
                                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                            </label>
                            <div class="col-sm-9">
                                <select name="revenue" class="form-control select2">
                                    <option value="" selected>-- @lang('global.label.select') --</option>
                                    @foreach (config('cmsConfig.module.member.commpany_revenue') as $k => $item)
                                        <option value="{{ $k }}"
                                            {{ !isset($data['member']) ? (old('revenue') == $k ? 'selected' : '') : (old('revenue', $data['member']['revenue']) == $k ? 'selected' : '') }}>
                                            {{ $item }}
                                        </option>
                                    @endforeach
                                </select>
                                @include('components.field-error', ['field' => 'revenue'])
                            </div>
                        </div>
                        {{-- research fund --}}
                        <div class="form-group row">
                            <label class="col-form-label col-sm-2 text-sm-right">
                                @lang('member.data.field_name.funding')
                            </label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control text-bolder" name="funding"
                                    value="{{ !isset($data['member']) ? old('funding') : old('funding', $data['member']['funding']) }}"
                                    placeholder="@lang('member.form.input_description.funding')" autofocus>
                                @include('components.field-error', ['field' => 'funding'])
                            </div>
                        </div>
                    @endif
                    {{-- it training --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('member.data.field_name.it_training')
                        </label>
                        <div class="col-sm-9">
                            <textarea class="form-control tiny-mce" name="it_training_{{ $key }}" placeholder="@lang('member.form.input_description.it_training')">{{ !isset($data['member']) ? old('it_training_' . $key) : old('it_training_' . $key, $data['member']->fieldLang($key, true) ? $data['member']->fieldLang($key, true)['it_training'] : '') }}</textarea>
                        </div>
                    </div>
                    {{-- it hardware --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('member.data.field_name.it_hardware')
                        </label>
                        <div class="col-sm-9">
                            <textarea class="form-control tiny-mce" name="it_hardware_procurement_{{ $key }}"
                                placeholder="@lang('member.form.input_description.it_hardware')">{{ !isset($data['member']) ? old('it_hardware_procurement_' . $key) : old('it_hardware_procurement_' . $key, $data['member']->fieldLang($key, true) ? $data['member']->fieldLang($key, true)['it_hardware_procurement'] : '') }}</textarea>
                        </div>
                    </div>
                    {{-- reasons --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('member.data.field_name.reasons')
                        </label>
                        <div class="col-sm-9">
                            <textarea class="form-control tiny-mce" name="reasons_{{ $key }}" placeholder="@lang('member.form.input_description.reasons')">{{ !isset($data['member']) ? old('reasons_' . $key) : old('reasons_' . $key, $data['member']->fieldLang($key, true) ? $data['member']->fieldLang($key, true)['reasons'] : '') }}</textarea>
                        </div>
                    </div>
                    {{-- expectations --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('member.data.field_name.expectations')
                        </label>
                        <div class="col-sm-9">
                            <textarea class="form-control tiny-mce" name="expectations_{{ $key }}" placeholder="@lang('member.form.input_description.expectations')">{{ !isset($data['member']) ? old('expectations_' . $key) : old('expectations_' . $key, $data['member']->fieldLang($key, true) ? $data['member']->fieldLang($key, true)['expectations'] : '') }}</textarea>
                        </div>
                    </div>
                    {{-- contributions --}}
                    <div class="form-group row">
                        <label class="col-form-label col-sm-2 text-sm-right">
                            @lang('member.data.field_name.contributions')
                        </label>
                        <div class="col-sm-9">
                            <textarea class="form-control tiny-mce" name="contributions_{{ $key }}" placeholder="@lang('member.form.input_description.contributions')">{{ !isset($data['member']) ? old('contributions_' . $key) : old('contributions_' . $key, $data['member']->fieldLang($key, true) ? $data['member']->fieldLang($key, true)['contributions'] : '') }}</textarea>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>


</div>
