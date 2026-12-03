<div class="card">
    <h5 class="card-header my-2">
        @lang('user.form.label.account')
    </h5>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- username --}}
        <div class="form-group">
            <label class="form-label">
                @lang('user.data.field_name.username')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <input type="text" class="form-control text-bolder @error('username') is-invalid @enderror" name="username"
                value="{{ !isset($data['member']) ? old('username') : old('username', $data['member']['username']) }}"
                placeholder="@lang('user.form.input_description.username')">
            @include('components.field-error', ['field' => 'username'])
        </div>
        {{-- password --}}
        <div class="form-group">
            <label class="form-label">
                @lang('user.data.field_name.password')
                @if (!isset($data['member']))
                    <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                @endif
            </label>
            <div class="input-group input-group-merge">
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="@lang('user.form.input_description.password')">
                <div class="input-group-append">
                    <i class="input-group-text toggle-password fi fi-rr-eye text-main" toggle="#password"></i>
                </div>
                @include('components.field-error', ['field' => 'password'])
            </div>
            @include('components.field-error', ['field' => 'password_confirmation'])
            <small class="form-text">
                @lang('user.data.field_description.password')
            </small>
        </div>

        {{-- password confirmation --}}
        <div class="form-group">
            <label class="form-label">
                @lang('user.form.input_caption.password_confirmation')
                @if (!isset($data['member']))
                    <i class="text-danger" title="@lang('global.form.label.required')">*</i>
                @endif
            </label>
            <div class="input-group input-group-merge">
                <input id="password_confirmation" type="password"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                    name="password_confirmation" placeholder="@lang('user.form.input_description.password_confirmation')">
                <div class="input-group-append">
                    <i class="input-group-text toggle-password-confirmation fi fi-rr-eye text-main"
                        toggle="#password_confirmation"></i>
                </div>
                @include('components.field-error', ['field' => 'password_confirmation'])
            </div>
        </div>
    </div>
</div>
