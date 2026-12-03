<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('member.data.field_name.c_level_person')
        </h5>

        <div class="box-btn">
            <label class="form-label">show</label>
            <div class="custom-control custom-checkbox">
                <input class="custom-control-input" id="show_c_level_person" type="checkbox"
                    name="config[show_c_level_person]" value="1"
                    {{ !isset($data['member']) ? (old('config.show_c_level_person') ? 'checked' : 'checked') : (old('config.show_c_level_person', $data['member']['config']['show_c_level_person']) ? 'checked' : '') }}>
                <label class="custom-control-label" for="show_c_level_person"></label>
            </div>
            <button id="add_person" type="button" class="btn btn-sm btn-dark w-icon">
                <i class="fi fi-rr-add"></i>
                <span>Add</span>
            </button>
        </div>
    </div>
    <hr class="border-light m-0">

    <div class="card-body">

        {{-- c level name --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('member.data.field_name.c_level_name')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" name="c_level_name"
                    value="{{ !isset($data['member']) ? old('c_level_name') : old('c_level_name', $data['member']['c_level_name']) }}"
                    placeholder="@lang('member.data.field_name.c_level_name')" autofocus>
                @include('components.field-error', ['field' => 'c_level_name'])
            </div>
        </div>
        {{-- c level position --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('member.data.field_name.c_level_position')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" name="c_level_position"
                    value="{{ !isset($data['member'])
                        ? old('c_level_position')
                        : old('c_level_position', $data['member']['c_level_position']) }}"
                    placeholder="@lang('member.data.field_name.c_level_position')" autofocus>
                @include('components.field-error', ['field' => 'c_level_position'])
            </div>
        </div>
        {{-- c level email --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('member.data.field_name.c_level_email')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" name="c_level_email"
                    value="{{ !isset($data['member']) ? old('c_level_email') : old('c_level_email', $data['member']['c_level_email']) }}"
                    placeholder="@lang('member.data.field_name.c_level_email')" autofocus>
                @include('components.field-error', ['field' => 'c_level_email'])
            </div>
        </div>
        {{-- c level phone --}}
        <div class="form-group row">
            <label class="col-form-label col-sm-2 text-sm-right">
                @lang('member.data.field_name.c_level_phone')
                <i class="text-danger" title="@lang('global.form.label.required')">*</i>
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control text-bolder" name="c_level_phone"
                    value="{{ !isset($data['member']) ? old('c_level_phone') : old('c_level_phone', $data['member']['c_level_phone']) }}"
                    placeholder="@lang('member.data.field_name.c_level_phone')" autofocus>
                @include('components.field-error', ['field' => 'c_level_phone'])
            </div>
        </div>
    </div>

    <div class="card-body" id="list_person">
        @if (isset($data['member']) && $data['member']['c_level_others'])
            @foreach ($data['member']['c_level_others'] as $index => $person)
                <div class="form-group num-list-person" id="delete-{{ $index + 1 }}">
                    <label class="form-label">Person {{ $index + 1 }}</label>
                    <div class="input-group">
                        <input type="text" class="form-control text-bolder"
                            name="c_level_others[{{ $index + 1 }}][name]" value="{{ $person['name'] }}"
                            placeholder="C-Level Name">
                        <span class="input-group-append">
                            <button class="btn btn-danger btn-sm" type="button" id="remove_person"
                                data-id="{{ $index + 1 }}"><i class="fi fi-rr-cross"></i></button>
                        </span>
                    </div>
                    <input type="text" class="form-control text-bolder"
                        name="c_level_others[{{ $index + 1 }}][position]" value="{{ $person['position'] }}"
                        placeholder="C-Level Position">
                    <input type="text" class="form-control text-bolder"
                        name="c_level_others[{{ $index + 1 }}][email]" value="{{ $person['email'] }}"
                        placeholder="C-Level Email">
                    <input type="text" class="form-control text-bolder"
                        name="c_level_others[{{ $index + 1 }}][phone]" value="{{ $person['phone'] }}"
                        placeholder="C-Level Phone">
                </div>
            @endforeach
        @endif
    </div>
</div>
