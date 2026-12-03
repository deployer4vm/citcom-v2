<?php

namespace App\MainCms\Controllers;

use App\Base\BaseController;
use App\Facades\Content;
use App\Facades\Document;
use App\Facades\Gallery;
use App\Facades\Inquiry;
use App\Facades\Page;
use App\Facades\Widget;
use App\MainCms\Models\City;
use App\MainCms\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HomeController extends BaseController
{
    /**
     * Index
     *
     * @param Illuminate\Http\Request $request
     *
     * @return Illuminate\View\View
     */
    public function index(Request $request): View
    {
        $this->buildParams();

        $data['widgets'] = Widget::getTypeData(
            [
                ['widget_set', 'home'],
                ['publish', 1],
                ['approval', 1],
                ['is_global', 0],
            ],
            0,
            false,
            [
                ['position', 'ASC'],
            ]
        );

        return view('web.home', compact('data'), [
            'title' => __('home.name'),
        ]);
    }

    /**
     * Search
     *
     * @param Illuminate\Http\Request $request
     *
     * @return Illuminate\View\View
     */
    public function search(Request $request): View
    {
        if (
            config('cmsConfig.website.system.is_single_page') ||
            !config('cmsConfig.system.url.search')
        ) {
            return abort(404);
        }

        $keyword = $request->input('keyword', '');
        if ($keyword == '') {
            return redirect()->route('home');
        }

        $filters[] = ['publish', 1];
        $filters[] = ['approval', 1];
        $filters[] = ['detail', 1];
        if ($keyword != '') {
            $filters['q'] = $keyword;
        }

        $data = [];

        if (config('cmsConfig.module.page.search')) {
            $data['pages'] = Page::listPage($filters, 0, false);
        }

        if (config('cmsConfig.module.content.search')) {
            $data['posts'] = Content::listPost($filters, 0, false);
        }

        return view('web.search', compact('data'), [
            'title' => __('search.name'),
        ]);
    }

    /**
     * Rss Feed
     *
     * @param Illuminate\Http\Request $request
     *
     * @return Illuminate\View\View
     */
    public function rssFeed(Request $request): View
    {
        if (
            config('cmsConfig.website.system.is_single_page') ||
            !config('cmsConfig.system.url.rssFeed')
        ) {
            return abort(404);
        }

        $data['title'] = config('cmsConfig.website.seo.meta_title');
        $data['description'] = config('cmsConfig.website.seo.meta_description');
        $data['content_posts'] = Content::listPost(
            [
                ['publish', 1],
                ['approval', 1],
                ['detail', 1],
            ],
            0,
            false
        );

        return view('web.rss-feed', compact('data'), [
            'title' => __('rss.name'),
        ]);
    }

    /**
     * Sitemap XML
     *
     * @param Illuminate\Http\Request $request
     *
     * @return Illuminate\Http\Response
     */
    public function sitemapXml(Request $request)
    {
        if (!config('cmsConfig.system.url.sitemap')) {
            return abort(404);
        }

        $filters[] = ['publish', 1];
        $filters[] = ['approval', 1];
        $filters[] = ['detail', 1];

        $data['languages'] = $this->listLanguage();
        $data['pages'] = Page::listPage($filters, 0, false);
        $data['content_sections'] = Content::listSection($filters, 0, false);
        $data['content_categories'] = Content::listCategory($filters, 0, false);
        $data['content_posts'] = Content::listPost($filters, 0, false);
        $data['gallery_categories'] = Gallery::listCategory($filters, 0, false);
        $data['gallery_albums'] = Gallery::listAlbum($filters, 0, false);
        $data['inquiries'] = Inquiry::listInquiry($filters, 0, false);

        return response()->view('web.sitemap-xml', [
            'title' => __('sitemap.name'),
            'data' => $data,
        ])->header('Content-Type', 'text/xml');
    }

    /**
     * Maintenance
     *
     * @return mixed
     */
    public function maintenance()
    {
        if (!config('cmsConfig.system.maintenance.active')) {
            return redirect()->route('home');
        }

        return view('web.maintenance', [
            'title' => __('maintenance.title'),
        ]);
    }

    public function getProvince()
    {
        $data = Province::get();
        return $data;
    }

    public function getCities(Request $request)
    {
        if (isset($request->province_ids)) {
            $provinces = Province::whereIn('id', $request->province_ids)->pluck('code')->toArray();
            $data = City::whereIn('province_code', $provinces)->get();
        } else {
            $data = City::get();
        }
        return $data;
    }

    public function getCity($provinceId)
    {
        try {
            $province = Province::where('id', $provinceId)->first();
            $data = City::where('province_code', $province['code'])->get();
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()]);
        }
    }
}
