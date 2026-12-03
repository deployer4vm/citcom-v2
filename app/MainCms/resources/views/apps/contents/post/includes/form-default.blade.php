<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('global.form.name_attribute', [
                'attribute' => __('content.post.name')
            ])
        </h5>
        <p>@lang('content.section.data.name') : <b class="text-main">{!! Str::limit($data['section']->fieldLang()['name'], 20) !!}</b></p>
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
                    <input class="custom-control-input" id="multiple_lang" type="checkbox" name="multiple_lang" value="1"
                        {{ isset($data['post']) ? ($data['post']['multiple_lang'] ? 'checked' : '') : '' }}>
                    <label class="custom-control-label" for="multiple_lang">@lang('global.label.optional.1')</label>
                </div>
                <small class="form-text">@lang('global.form.input_description.multiple_lang')</small>
            </div>
        </div>
        @endif

        @include('components.lang-tabs')
        <div class="tab-content">
            @foreach ($data['languages'] as $key => $item)
            <div class="tab-pane fade {{ $key == app()->getLocale() ? 'show active' : '' }}" id="{{ $key }}_tab">
                @if (count($data['languages']) > 1)
                <h5 class="text-center font-weight-semibold tab_lang">
                    @lang('global.label.language') : <b class="text-main">{{ $item['name'] }}</b>
                </h5>
                @endif

                {{-- title --}}
                <div class="form-group row">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.title')
                        @if ($key == app()->getLocale())
                        <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                        @endif
                    </label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control text-bolder {{ $key == app()->getLocale() ? 'convert_slug' : '' }}" name="title_{{ $key }}" 
                            value="{{ !isset($data['post']) ? old('title_'.$key) : 
                                old('title_'.$key, ($data['post']->fieldLang($key, true) ? 
                                $data['post']->fieldLang($key, true)['title'] : '')) }}" 
                            placeholder="@lang('global.form.input_description.title')" autofocus>
                        @include('components.field-error', ['field' => 'title_'.$key])
                    </div>
                </div>
                @if ($key == app()->getLocale())
                {{-- slug --}}
                <div class="form-group row">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.slug')
                        <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                    </label>
                    <div class="col-sm-10">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    {{ url('/').'/'.$data['section']['slug'].'/' }}
                                </span>
                            </div>
                            <input type="text" class="form-control text-bolder slug_spot" name="slug" 
                                value="{{ !isset($data['post']) ? old('slug') : old('slug', $data['post']['slug']) }}" 
                                placeholder="@lang('global.form.input_description.slug_placeholder')">
                        </div>
                        @include('components.field-error', ['field' => 'slug'])
                        <small class="form-text">@lang('global.form.input_description.slug')</small>
                    </div>
                </div>
                @endif
                {{-- intro --}}
                @php
                    $showIntro = !$data['section']['config']['post_show_intro'] || 
                        (isset($data['post']) && !$data['post']['config']['show_intro']);
                @endphp
                <div class="form-group row {{ $showIntro ? 'hide-form' : '' }}">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.intro')
                    </label>
                    <div class="col-sm-10">
                        <textarea class="form-control tiny-mce" name="intro_{{ $key }}" placeholder="@lang('global.form.input_description.intro')">{{ !isset($data['post']) ? old('intro_'.$key) : old('intro_'.$key, ($data['post']->fieldLang($key, true) ? $data['post']->fieldLang($key, true)['intro'] : '')) }}</textarea>
                        <small class="form-text">Pastikan konten yang di paste sudah dalam bentuk clear formating, disarankan copy dari notepad.</small>
                    </div>
                </div>
                {{-- content --}}
                @php
                    $showContent = !$data['section']['config']['post_show_content'] || 
                        (isset($data['post']) && !$data['post']['config']['show_content']);
                @endphp
                <div class="form-group row {{ $showContent ? 'hide-form' : '' }}">
                    <label class="col-form-label col-sm-2 text-sm-right">
                        @lang('global.form.input_caption.content')
                    </label>
                    <div class="col-sm-10">
                        <textarea class="form-control tiny-mce" name="content_{{ $key }}" placeholder="@lang('global.form.input_description.content')">{{ !isset($data['post']) ? old('content_'.$key) : old('content_'.$key, ($data['post']->fieldLang($key, true) ? $data['post']->fieldLang($key, true)['content'] : '')) }}</textarea>
                        <small class="form-text">Pastikan konten yang di paste sudah dalam bentuk clear formating, disarankan copy dari notepad.</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <hr class="border-light m-0 mb-2">
    <div class="card-footer justify-content-center">
        <div class="box-btn">
            <button class="btn btn-main w-icon" type="submit" name="action" value="back" 
                title="{{ isset($data['post']) ? __('global.button.save_change') : __('global.button.save') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['post']) ? __('global.button.save_change') : __('global.button.save') }}</span>
            </button>
            <button class="btn btn-success w-icon" type="submit" name="action" value="exit" 
                title="{{ isset($data['post']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                <i class="fi fi-rr-disk"></i>
                <span>{{ isset($data['post']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
            </button>
            <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                <i class="fi fi-rr-refresh"></i>
                <span>{{ __('global.button.reset') }}</span>
            </button>
        </div>
    </div>
</div>