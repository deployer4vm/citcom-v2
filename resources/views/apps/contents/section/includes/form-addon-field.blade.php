<div class="card hide-form">
    <div class="card-header">
        <h5 class="my-2">
            @lang('content.label.addon_field')
        </h5>
        <div class="box-btn">
            <button type="button" id="add_addon_field" class="btn btn-dark btn-sm w-icon"
                title="lang('content.section.form.action.add')">
                <i class="fi fi-rr-add"></i>
                <span>@lang('content.section.form.action.add')</span>
            </button>
        </div>
    </div>
    <div class="card-body">
        <p>Checbox field caption format (JSON) : ["Field Caption",{"OPTION_VALUE1":"Option caption 1","OPTION_VALUE2":"Option caption 2"}]</p>
    </div>
    <hr class="border-light m-0">

    <div class="table-responsive">
        <table class="table table-borderles">
            <thead>
                <tr>
                    <th>NAME</th>
                    <th>TYPE</th>
                    <th>VALUE</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="list_addon_field">
                @if (isset($data['section']) && $data['section']['addon_fields'])
                    @foreach ($data['section']['addon_fields'] as $key => $val)
                    <tr class="num-addon-list" id="delete-addon-{{ $key }}">
                        <td>
                            <div class="form-group">
                                <input type="text" class="form-control text-bolder" name="af_name[]" placeholder="name"
                                    value="{{ $val['name'] }}" {{ !Auth::user()->hasRole('super') ? 'readonly' : '' }}>
                            </div>
                        </td>
                        <td>
                            <div class="form-group">
                                <select class="form-control text-bolder" name="af_type[]" data-style="btn-default">
                                    @foreach (config('cmsConfig.module.content.addon_field') as $keyT => $valT)
                                        <option value="{{ $keyT }}" {{ $keyT == $val['type'] ? 'selected' : '' }}>
                                            {{ $valT }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </td>
                        <td>
                            <div class="form-group">
                                <textarea class="form-control text-bolder" name="af_value[]" placeholder="value">{{ $val['value'] }}</textarea>
                            </div>
                        </td>
                        <td style="width: 30px;">
                            <button type="button" class="btn icon-btn btn-danger" id="remove_addon_field" data-id="{{ $key }}"><i class="fi fi-rr-cross"></i></button>
                        </td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
