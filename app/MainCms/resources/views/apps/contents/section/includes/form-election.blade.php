@php
    $electionSection = $data['section'] ?? null;
@endphp
<div class="card mt-3 mb-3">
    <h5 class="card-header">@lang('election.settings')</h5>
    <div class="card-body">
        <div class="form-group">
            <input type="hidden" name="election_enabled" value="0">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" id="election-enabled" name="election_enabled" value="1" class="custom-control-input"
                    aria-controls="election-settings" @checked(old('election_enabled', $electionSection?->election_enabled))>
                <label for="election-enabled" class="custom-control-label">@lang('election.enable')</label>
            </div>
            @error('election_enabled')<div class="text-danger" role="alert">{{ $message }}</div>@enderror
            {{-- <p class="form-text text-muted mb-0">@lang('election.admin_hint')</p> --}}
        </div>
        <div id="election-settings">
            <p>@lang('election.one_company')</p>
            <p class="text-muted">@lang('election.schedule_hint', ['timezone' => config('app.timezone')])</p>
            <div class="form-group">
                <label for="election-status">@lang('election.status')</label>
                <select id="election-status" class="form-control" name="election_status">
                    @foreach (['draft', 'open', 'closed'] as $status)
                        <option value="{{ $status }}" @selected(old('election_status', $electionSection?->election_status ?? 'draft') === $status)>
                            {{ __('election.states.'.$status) }}
                        </option>
                    @endforeach
                </select>
                @error('election_status')<div class="text-danger" role="alert">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                @foreach (['election_starts_at' => 'starts_at', 'election_ends_at' => 'ends_at'] as $field => $caption)
                    <div class="col-md-6 form-group">
                        <label for="{{ $field }}">{{ __('election.'.$caption) }}</label>
                        <input type="datetime-local" class="form-control" id="{{ $field }}" name="{{ $field }}"
                            value="{{ old($field, $electionSection?->{$field}?->format('Y-m-d\TH:i')) }}"
                            @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                        @error($field)<div id="{{ $field }}-error" class="text-danger" role="alert">{{ $message }}</div>@enderror
                    </div>
                @endforeach
            </div>
            <small class="text-muted">*@lang('election.lock_hint')</small>
        </div>
    </div>
</div>
<script>
    (function () {
        const toggle = document.getElementById('election-enabled');
        const settings = document.getElementById('election-settings');
        function updateElectionSettings() {
            settings.hidden = !toggle.checked;
            settings.querySelectorAll('input[type="datetime-local"]').forEach(function (input) {
                input.required = toggle.checked;
                input.disabled = !toggle.checked;
            });
        }
        toggle.addEventListener('change', updateElectionSettings);
        updateElectionSettings();
    })();
</script>
