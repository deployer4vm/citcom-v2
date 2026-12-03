<div class="card">
    <div class="card-header">
        <h5 class="my-2">
            @lang('inquiry.form.label.email_setting')s
        </h5>
    </div>
    <hr class="border-light m-0">

    <div class="card-body">
        {{-- email --}}
        <div class="form-group">
            <label class="form-label">@lang('inquiry.data.field_name.email')</label>
            <input class="form-control" data-role="tagsinput" name="email" 
                value="{{ !isset($data['inquiry']) ? old('email') : old('email', $data['inquiry']['mail_convert']) }}" placeholder="">
            <small class="form-text">@lang('global.label.separated_comma')</small>
        </div>

        {{-- mail sender template  --}}
        <div class="form-group checked-mail-sender">
            <label class="form-label">@lang('inquiry.data.field_name.mail_sender_template')</label>
            <textarea class="form-control tiny-mce" name="mail_sender_template" placeholder="@lang('inquiry.form.input_description.mail_sender_template')">{{ !isset($data['inquiry']) ? old('mail_sender_template') : old('mail_sender_template', $data['inquiry']['mail_sender_template']) }}</textarea>
        </div>
    </div>
</div>