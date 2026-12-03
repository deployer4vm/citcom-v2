<?php

namespace App\MainCms\Controllers\Content;

use App\Base\BaseController;
use App\Facades\Content;
use App\Facades\Widget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class ContentCategoryController extends BaseController
{
    public function __construct()
    {
        if (
            config('cmsConfig.website.system.is_single_page') || 
            !config('cmsConfig.module.content.active_childs.category')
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
        if (
            !config('cmsConfig.module.content.active_childs.category') && 
            !config('cmsConfig.module.content.url_list.category')
        ) {
            return redirect()->route('home');
        }

        $data['cover'] = config('cmsConfig.website.default.content_cover');
        $data['banner'] = config('cmsConfig.website.default.content_banner');
        
        $filters[] = ['publish', 1];
        $filters[] = ['approval', 1];
        if (!Auth::guard()->check()) {
            $filters[] = ['public', 1];
        }

        $ordering = [];
        foreach (config('cmsConfig.module.content.ordering.default_category') as $key => $value) {
            $ordering[] = [$key, $value];
        }

        $data['categories'] = Content::listCategory(
            $filters,
            config('cmsConfig.website.default.content_limit'),
            true,
            $ordering
        );

        return view('web.contents.category.list', compact('data'), [
            'title' => __('content.category.name'),
            'breadcrumbs' => [
                __('content.category.name') => '',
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
        $slug = $request->route('slug');
        $slugCategory = $request->route('slugCategory');

        $data['section'] = Content::getSectionModel(['slug' => $slug]);

        if (!$data['section'] || !$data['section']['publish'] || $data['section']['approval'] != 1) {
            return redirect()->route('home');
        }

        $data['read'] = Content::getCategoryModel(['section_id' => $data['section']['id'], 'slug' => $slugCategory]);

        //check
        if (!$data['read'] || !$data['read']['publish'] || $data['read']['approval'] != 1) {
            return redirect()->route('home');
        }

        if (!$data['read']['detail']) {
            return redirect()->route('content.section.read.'.$data['section']['slug']);
        }

        if (!$data['read']['public'] && !Auth::guard()->check()) {
            return redirect()->route('login.fe')->with('warning', __('auth.alert.login_request'));
        }

        // filtering
        $filters[] = ['section_id', $data['section']['id']];
        $filters[] = ['category_id', $data['read']['id']];
        $filters[] = ['publish', 1];
        $filters[] = ['approval', 1];
        $filters[] = ['detail', 1];
        if ($request->get('q') != '') {
            $filters[]['q'] = $request->get('q');
        }

        // post
        if ($data['section']['config']['post']) {
            $data['posts'] = Content::listPost(
                $filters,
                $data['read']['config']['post_limit'],
                $data['read']['config']['post_paginate'],
                [
                    [$data['read']['config']['post_order_by'], $data['read']['config']['post_order_type']]
                ]
            );
            if ($data['read']['config']['post_paginate']) {
                $data['number_posts'] = $data['posts']->firstItem();
                $data['posts']->withQueryString();
            }
        }

        // widgets
        $data['widgets'] = Widget::getTypeData(
            [
                ['widget_set', 'content_category'],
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
        if ($data['read']['template_id']) {
            $blade = 'custom.'.Str::replace('.blade.php', '', $data['read']['template']['filename']);
        } elseif (!$data['read']['template_id'] && $data['section']['template_detail_category_id']) {
            $blade = 'custom.'.Str::replace('.blade.php', '', $data['section']['templateDetailCategory']['filename']);
        }

        // record hits
        Content::updateCategory_recordHits(['id' => $data['read']['id']]);

        return view('web.contents.category.'.$blade, compact('data'), [
            'title' => $data['section']->fieldLang()['name'].' - '.$data['read']->fieldLang()['name'],
            'breadcrumbs' => [
                $data['section']->fieldLang()['name'] => route('content.section.read.'.$data['section']['slug']),
                $data['read']->fieldLang()['name'] => ''
            ],
        ]);
    }
}