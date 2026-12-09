@if (request()->attributes->has(\App\Services\UserImpersonation::class))
<div role="region" aria-label="Login as" style="position: fixed; z-index: 1200; bottom: 1rem; left: 1rem; max-width: calc(100% - 2rem); padding: .75rem 1rem; border-radius: .5rem; background: #202938; color: #fff; box-shadow: 0 .25rem 1rem #0004;">
    <p style="margin: 0 0 .5rem;">Viewing as <strong>{{ auth()->user()->name }}</strong> · Read-only</p>
    <form action="{{ route('user.bypass.stop') }}" method="POST">
        @csrf
        <button type="submit" style="padding: .25rem .5rem; border: 1px solid currentColor; border-radius: .25rem; background: transparent; color: inherit;">Return to my account</button>
    </form>
</div>
@endif
