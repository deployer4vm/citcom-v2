<meta name="robots" content="index,follow" />
<meta name="googlebot" content="index,follow" />
<meta name="revisit-after" content="2 days" />
<meta name="author" content="{{ config('cmsConfig.system.developer.name') }}">
<meta name="expires" content="never" />

<meta name="google-site-verification" content="{!! config('cmsConfig.website.seo.google_verification') !!}" />
<meta name="p:domain_verify" content="{!! config('cmsConfig.website.seo.domain_verification') !!}" />

<!-- Open Graph -->
<meta property="og:locale" content="{{ config('app.faker_locale') }}" />
<meta property="og:site_name" content="{{ route('home') }}">
<meta property="og:title" content="{!! isset($data['meta_title'])
    ? strip_tags($data['meta_title'])
    : strip_tags(config('cmsConfig.website.seo.meta_title')) !!}" />
<meta property="og:url" name="url" content="{{ url()->full() }}">
<meta property="og:description" content="{!! isset($data['meta_description'])
    ? $data['meta_description']
    : config('cmsConfig.website.seo.meta_description') !!}" />
<meta property="og:image" content="{!! isset($data['cover']) ? asset($data['cover']) : config('cmsConfig.website.seo.open_graph') !!}" />
<meta property="og:type" content="website" />

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{!! isset($data['meta_title'])
    ? strip_tags($data['meta_title'])
    : strip_tags(config('cmsConfig.website.seo.meta_title')) !!}">
<meta name="twitter:site" content="{{ url()->full() }}">
<meta name="twitter:creator" content="{!! isset($data['creator']) ? $data['creator'] : 'Administrator Web' !!}">
<meta name="twitter:description" content="{!! isset($data['meta_description'])
    ? strip_tags($data['meta_description'])
    : strip_tags(config('cmsConfig.website.seo.meta_description')) !!}">
<meta name="twitter:image" content="{!! isset($data['cover']) ? asset($data['cover']) : config('cmsConfig.website.seo.open_graph') !!}">
