<?php

namespace App\MainCms\Controllers\Gallery;

use App\Base\BaseController;
use App\Facades\Gallery;
use App\Facades\Widget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class GalleryCategoryController extends BaseController
{
    public function __construct()
    {
        if (
            config('cmsConfig.website.system.is_single_page') || 
            !config('cmsConfig.module.gallery.active_childs.category')
        ) {
            return abort(404);
        }
    }

    /**
     * List
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function list(Request $request)
    {
        if (!config('cmsConfig.module.gallery.active') && !config('cmsConfig.module.gallery.url_list')) {
            return redirect()->route('home');
        }

        $data['cover'] = config('cmsConfig.website.default.content_cover');
        $data['banner'] = config('cmsConfig.website.default.content_banner');
        $limit = config('cmsConfig.website.default.content_limit');

        // data
        $orderCategory = [];
        foreach (config('cmsConfig.module.gallery.ordering.default_category') as $key => $value) {
            $orderCategory[] = [$key, $value];
        }
        $data['categories'] = Gallery::listCategory(
            [
                ['publish', 1],
                ['approval', 1]
            ],
            $limit,
            true,
            $orderCategory 
        );

        $orderAlbum = [];
        foreach (config('cmsConfig.module.gallery.ordering.default_album') as $key => $value) {
            $orderAlbum[] = [$key, $value];
        }
        $data['albums'] = Gallery::listAlbum(
            [
                ['publish', 1],
                ['approval', 1]
            ],
            $limit,
            true,
            $orderAlbum 
        );

        $orderFiles = [];
        foreach (config('cmsConfig.module.gallery.ordering.default_file') as $key => $value) {
            $orderFiles[] = [$key, $value];
        }
        $data['files'] = Gallery::listFile(
            [
                ['publish', 1]
            ],
            $limit,
            true,
            $orderFiles 
        );

        return view('web.galleries.list', compact('data'), [
            'title' => __('language_text.gallery.title'),
            'breadcrumbs' => [
                __('language_text.gallery.title') => '',
            ],
        ]);
    }

    /**
     * Read
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function read(Request $request)
    {
        $slug = $request->route('slugCategory');
        $data['read'] = Gallery::getCategoryModel(['slug' => $slug]);

        // check
        if (!$data['read'] || !$data['read']['publish'] || $data['read']['approval'] != 1) {
            return redirect()->route('home');
        }

        if (!$data['read']['detail']) {
            return redirect()->route('home');
        }

        if (!$data['read']['public'] && !Auth::guard()->check()) {
            return redirect()->route('login.fe')->with('warning', __('auth.alert.login_request'));
        }

        // filtering
        $filters[] = ['category_id', $data['read']['id']];
        $filters[] = ['publish', 1];
        if ($request->get('q') != '') {
            $filters[]['q'] = $request->get('q');
        }

        // files
        $data['files'] = Gallery::listFile(
            $filters,
            $data['read']['config']['file_limit'],
            $data['read']['config']['file_paginate'],
            [
                [$data['read']['config']['file_order_by'], $data['read']['config']['file_order_type']]
            ]
        );
        if ($data['read']['config']['file_paginate']) {
            $data['number_files'] = $data['files']->firstItem();
            $data['files']->withQueryString();
        }

        // albums
        $filters[] = ['approval', 1];
        $filters[] = ['detail', 1];
        $data['albums'] = Gallery::listAlbum(
            $filters,
            $data['read']['config']['album_limit'],
            $data['read']['config']['album_paginate'],
            [
                [$data['read']['config']['album_order_by'], $data['read']['config']['album_order_type']]
            ]
        );
        if ($data['read']['config']['album_paginate']) {
            $data['number_albums'] = $data['albums']->firstItem();
            $data['albums']->withQueryString();
        }

        // widgets
        $data['widgets'] = Widget::getTypeData(
            [
                ['widget_set', 'gallery_category'],
                ['publish', 1],
                ['approval', 1],
                ['is_global', 0]
            ],
            0,
            false,
            [
                ['position', 'ASC']
            ]
        );

        // other data
        $data['custom_fields'] = $data['read']['custom_fields'];
        $data['creator'] = $data['read']['createBy']['name'];
        $data['cover'] = $data['read']['cover_src'];
        $data['banner'] = $data['read']['banner_src'];

        // meta data
        $data['meta_title'] = $data['read']->fieldLang()['name'];
        if ($data['read']['seo']['meta_title']) {
            $data['meta_title'] = Str::limit(strip_tags($data['read']['seo']['meta_title']), 69);
        }

        $data['meta_description'] = config('cmsConfig.website.seo.meta_description');
        if ($data['read']['seo']['meta_description']) {
            $data['meta_description'] = $data['read']['seo']['meta_description'];
        } elseif (!$data['read']['seo']['meta_description'] && $data['read']->fieldLang()['description']) {
            $data['meta_description'] = Str::limit(strip_tags($data['read']->fieldLang()['description']), 155);
        }

        $data['meta_keywords'] = config('cmsConfig.website.seo.meta_keywords');
        if ($data['read']['seo']['meta_keywords']) {
            $data['meta_keywords'] = $data['read']['seo']['meta_keywords'];
        }

        //share
        $data['share_facebook'] = "https://www.facebook.com/share.php?u=".URL::full().
            "&title=".$data['read']->fieldLang()['name']."";
        $data['share_twitter'] = 'https://twitter.com/intent/tweet?text='.
            str_replace('#', '', $data['read']->fieldLang()['name']).'&url='.URL::full();
        $data['share_whatsapp'] = "whatsapp://send?text=".$data['read']->fieldLang()['name'].
            " ".URL::full()."";
        $data['share_linkedin'] = "https://www.linkedin.com/shareArticle?mini=true&url=".
            URL::full()."&title=".$data['read']->fieldLang()['name']."&source=".request()->root()."";
        $data['share_pinterest'] = "https://pinterest.com/pin/create/bookmarklet/?media=".
            $data['cover']."&url=".URL::full()."&is_video=false&description=".$data['read']->fieldLang()['name']."";

        $blade = 'detail';
        if ($data['read']['template_list_id']) {
            $blade = 'list.'.Str::replace('.blade.php', '', $data['read']['templateList']['filename']);
        }

        // record hits
        Gallery::updateCategory_recordHits(['id' => $data['read']['id']]);

        return view('web.galleries.category.'.$blade, compact('data'), [
            'title' => __('language_text.gallery.title').' - '.$data['read']->fieldLang()['name'],
            'breadcrumbs' => [
                __('language_text.gallery.title') => '',
                $data['read']->fieldLang()['name'] => ''
            ],
        ]);
    }
}