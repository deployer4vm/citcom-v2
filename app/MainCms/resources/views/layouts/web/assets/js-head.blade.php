@php($websiteScript = 'website/js/main.js')
<script type="module" crossorigin src="{{ asset($websiteScript) }}?v={{ filemtime(public_path($websiteScript)) }}"></script>
@php($websiteStyles = 'website/css/main.css')
<link rel="stylesheet" crossorigin href="{{ asset($websiteStyles) }}?v={{ filemtime(public_path($websiteStyles)) }}">
