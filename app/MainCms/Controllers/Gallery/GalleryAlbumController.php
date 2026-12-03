<?php

namespace App\MainCms\Controllers\Gallery;

use App\Base\BaseController;
use App\Facades\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class GalleryAlbumController extends BaseController
{
    public function __construct()
    {
        if (
            config('cmsConfig.website.system.is_single_page') || 
            !config('cmsConfig.module.gallery.active_childs.album')
        ) {
            return abort(404);
        }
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
        $slug = $request->route('slugAlbum');
        $data['read'] = Gallery::getAlbumModel(['slug' => $slug]);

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
        $filters[] = ['album_id', $data['read']['id']];
        $filters[] = ['publish', 1];
        if ($request->get('q') != '') {
            $filters[]['q'] = $request->get('q');
        }

        // data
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

        $blade = 'album.detail';
        if ($data['read']['template_id']) {
            $blade = 'album.custom.'.Str::replace('.blade.php', '', $data['read']['template']['filename']);
        } elseif ($data['read']['gallery_category_id'] && $data['read']['category']['template_detail_id']) {
            $blade = 'category.detail.'.Str::replace('.blade.php', '', $data['read']['category']['templateDetail']['filename']);
        }

        // record hits
        Gallery::updateAlbum_recordHits(['id' => $data['read']['id']]);

        return view('web.galleries.'.$blade, compact('data'), [
            'title' => __('language_text.gallery.title').' - '.$data['read']->fieldLang()['name'],
            'breadcrumbs' => [
                __('language_text.gallery.title') => '',
                $data['read']->fieldLang()['name'] => ''
            ],
        ]);
    }
}