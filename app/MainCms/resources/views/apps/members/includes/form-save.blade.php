<div class="card">
    <div class="card-body">
        <div class="justify-content-center">
            <div class="box-btn">
                <button class="btn btn-main w-icon" type="submit" name="action" value="back"
                    title="{{ isset($data['member']) ? __('global.button.save_change') : __('global.button.save') }}">
                    <i class="fi fi-rr-disk"></i>
                    <span>{{ isset($data['member']) ? __('global.button.save_change') : __('global.button.save') }}</span>
                </button>
                @if (!Auth::user()->hasRole('member'))
                    <button class="btn btn-success w-icon" type="submit" name="action" value="exit"
                        title="{{ isset($data['member']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}">
                        <i class="fi fi-rr-disk"></i>
                        <span>{{ isset($data['member']) ? __('global.button.save_change_exit') : __('global.button.save_exit') }}</span>
                    </button>
                @endif
                <button type="reset" class="btn btn-default w-icon" title="{{ __('global.button.reset') }}">
                    <i class="fi fi-rr-refresh"></i>
                    <span>{{ __('global.button.reset') }}</span>
                </button>
            </div>
        </div>
    </div>
</div>
