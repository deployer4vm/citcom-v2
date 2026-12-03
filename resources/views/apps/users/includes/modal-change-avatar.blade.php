<div class="modal fade" id="modal-change-avatar">
    <div class="modal-dialog">
        <form class="modal-content" action="{{ route('user.profile.avatar.change') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="modal-header">
                <h5 class="modal-title">
                    @lang('global.button.change') 
                    <span class="font-weight-light">@lang('user.data.field_name.avatar')</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i class="fi fi-rr-cross-small"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    @isset ($data['user']['avatar']['filename'])
                    <input type="hidden" name="old_avatar" value="{{ $data['user']['avatar']['filename'] }}">
                    @endisset
                    <div class="custom-file">
                        <input type="file" class="custom-file-input @error('avatar') is-invalid @enderror" id="customFileLang" lang="en" name="avatar">
                        <label class="custom-file-label btn-main" for="customFileLang">
                            @lang('global.label.browse')
                        </label>
                    </div>
                    @include('components.field-error', ['field' => 'avatar'])
                    <small class="form-text">
                        @lang('global.label.allowed') : <strong>{{ Str::upper(config('cmsConfig.system.file.avatar.mimes')) }}</strong>.
                        @lang('global.label.pixel') : <strong>{{ config('cmsConfig.system.file.avatar.pixel') }}</strong>.
                        @lang('global.label.max_size') : <strong class="size_avatar"></strong>
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default w-icon mr-2" data-dismiss="modal" title="@lang('global.button.cancel')">
                    <i class="fi fi-rr-cross-circle"></i> <span>@lang('global.button.cancel')</span>
                </button>
                <button type="submit" class="btn btn-main w-icon" title="@lang('global.button.save_change')">
                    <i class="fi fi-rr-disk"></i> <span>@lang('global.button.change')</span>
                </button>
            </div>
        </form>
    </div>
</div>