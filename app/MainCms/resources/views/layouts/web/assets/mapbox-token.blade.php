@php($mapboxPublicToken = config('services.mapbox.public_token', ''))
@if (is_string($mapboxPublicToken) && str_starts_with($mapboxPublicToken, 'pk.'))
    <meta name="mapbox-access-token" content="{{ $mapboxPublicToken }}">
@endif
