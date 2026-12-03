<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">
@foreach ($data['languages'] as $key => $lang)
    {{-- home --}}
    <url>
        <loc>{{ $key == config('app.fallback_locale') ? url('/') : url($key) }}</loc>
        <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
        <priority>1.00</priority>
    </url>
    
    {{-- search --}}
    @if (config('cmsConfig.system.url.search'))    
    <url>
        <loc>{{ $key == config('app.fallback_locale') ? url('search') : url($key.'/search') }}</loc>
        <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
        <priority>0.04</priority>
    </url>
    @endif

    {{-- page --}}
    @if (config('cmsConfig.module.page.active'))
        @if (config('cmsConfig.module.page.url_list'))
        <url>
            <loc>{{ $key == config('app.fallback_locale') ? url('page') : url($key.'/page') }}</loc>
            <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
            <priority>0.04</priority>
        </url>
        @endif
        @foreach ($data['pages'] as $page)
        <url>
            @if (!$page['parent'])
            <loc>{{ $key == config('app.fallback_locale') ? url($page['slug']) : url($key.'/'.$page['slug']) }}</loc>
            @else
            <loc>{{ $key == config('app.fallback_locale') ? url($page['slug_child']) : url($key.'/'.$page['slug_child']) }}</loc>
            @endif
            <lastmod>{{ \Carbon\Carbon::parse($page['updated_at'])->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            @if (!$page['parent'])
            <priority>0.80</priority>
            @else
            <priority>0.64</priority>
            @endif
        </url>
        @endforeach
    @endif

    {{-- content --}}
    @if (config('cmsConfig.module.content.active'))
        @if (config('cmsConfig.module.content.url_list.section'))
        <url>
            <loc>{{ $key == config('app.fallback_locale') ? url('content/section') : url($key.'/content/section') }}</loc>
            <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
            <priority>0.04</priority>
        </url>
        @endif
        @foreach ($data['content_sections'] as $section)
        <url>
            <loc>{{ $key == config('app.fallback_locale') ? url($section['slug']) : url($key.'/'.$section['slug']) }}</loc>
            <lastmod>{{ \Carbon\Carbon::parse($section['updated_at'])->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.80</priority>
        </url>
        @endforeach
        @if (config('cmsConfig.module.content.url_list.catagory'))
        <url>
            <loc>{{ $key == config('app.fallback_locale') ? url('content/catagory') : url($key.'/content/catagory') }}</loc>
            <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
            <priority>0.04</priority>
        </url>
        @endif
        @foreach ($data['content_categories'] as $category)
        <url>
            <loc>{{ $key == config('app.fallback_locale') ? url($category['section']['slug'].'/cat/'.$category['slug']) : url($key.'/'.$category['section']['slug'].'/cat/'.$category['slug']) }}</loc>
            <lastmod>{{ \Carbon\Carbon::parse($category['updated_at'])->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.51</priority>
        </url>
        @endforeach
        @if (config('cmsConfig.module.content.url_list.post'))
        <url>
            <loc>{{ $key == config('app.fallback_locale') ? url('content/post') : url($key.'/content/post') }}</loc>
            <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
            <priority>0.04</priority>
        </url>
        @endif
        @foreach ($data['content_posts'] as $post)
        <url>
            <loc>{{ $key == config('app.fallback_locale') ? url($post['section']['slug'].'/'.$post['slug']) : url($key.'/'.$post['section']['slug'].'/'.$post['slug']) }}</loc>
            <lastmod>{{ \Carbon\Carbon::parse($post['updated_at'])->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.64</priority>
        </url>
        @endforeach
    @endif

    {{-- gallery --}}
    @if (config('cmsConfig.module.gallery.active'))
    @if (config('cmsConfig.module.gallery.url_list'))
    <url>
        <loc>{{ $key == config('app.fallback_locale') ? url('gallery') : url($key.'/gallery') }}</loc>
        <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
        <priority>0.04</priority>
    </url>
    @endif
    @foreach ($data['gallery_categories'] as $category)
    <url>
        <loc>{{ $key == config('app.fallback_locale') ? url('gallery/cat/'.$category['slug']) : url($key.'/gallery/cat/'.$category['slug']) }}</loc>
        <lastmod>{{ \Carbon\Carbon::parse($category['updated_at'])->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.51</priority>
    </url>
    @endforeach
    @foreach ($data['gallery_albums'] as $album)
    <url>
        <loc>{{ $key == config('app.fallback_locale') ? url('gallery/'.$album['slug']) : url($key.'/gallery/'.$album['slug']) }}</loc>
        <lastmod>{{ \Carbon\Carbon::parse($album['updated_at'])->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.64</priority>
    </url>
    @endforeach
    @endif

    {{-- inquiry --}}
    @if (config('cmsConfig.module.inquiry.active'))
        @if (config('cmsConfig.module.inquiry.url_list'))
        <url>
            <loc>{{ $key == config('app.fallback_locale') ? url('inquiry') : url($key.'/inquiry') }}</loc>
            <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
            <priority>0.04</priority>
        </url>
        @endif
        @foreach ($data['inquiries'] as $inquiry)
        <url>
            <loc>{{ $key == config('app.fallback_locale') ? url($inquiry['slug']) : url($key.'/'.$inquiry['slug']) }}</loc>
            <lastmod>{{ \Carbon\Carbon::parse($inquiry['updated_at'])->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.80</priority>
        </url>
        @endforeach
    @endif
@endforeach
</urlset>
