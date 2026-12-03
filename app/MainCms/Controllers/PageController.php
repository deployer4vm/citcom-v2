<?php

namespace App\MainCms\Controllers;

use App\Base\BaseController;
use App\Facades\Page;
use App\Facades\Widget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Illuminate\Support\Str;
use App\Facades\Menu;

class PageController extends BaseController
{
    public function __construct()
    {
        if (
            config('cmsConfig.website.system.is_single_page') ||
            !config('cmsConfig.module.page.active')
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
        if (!config('cmsConfig.module.page.active') && !config('cmsConfig.module.page.url_list')) {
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
        foreach (config('cmsConfig.module.page.ordering.default') as $key => $value) {
            $ordering[] = [$key, $value];
        }

        $data['pages'] = Page::listPage(
            $filters,
            config('cmsConfig.website.default.content_limit'),
            true,
            $ordering
        );

        return view('web.pages.list', compact('data'), [
            'title' => __('page.name'),
            'breadcrumbs' => [
                __('page.name') => '',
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
        $slug = collect(request()->segments())->last();
        $data['read'] = Page::getPageModel(['slug' => $slug]);

        // check
        if (!$data['read'] || !$data['read']['publish'] || $data['read']['approval'] != 1) {
            return redirect()->route('home');
        }

        if (!$data['read']['detail']) {
            return redirect()->route('home');
            if ($data['read']['parent']) {
                return redirect()->route('page.read.' . $data['read']->getParent()['slug']);
            }
        }

        if (!$data['read']['public'] && !Auth::guard()->check()) {
            return redirect()->route('login.fe')->with('warning', __('auth.alert.login_request'));
        }

        // childs
        $data['childs'] = Page::listPage(
            [
                ['parent', $data['read']['id']],
                ['publish', 1],
                ['approval', 1]
            ],
            $data['read']['config']['child_limit'],
            $data['read']['config']['child_paginate'] ? true : false,
            [
                [$data['read']['config']['child_order_by'], $data['read']['config']['child_order_type']]
            ]
        );

        foreach ($data['childs'] as $key => $child) {
            $child['childs'] = Page::listPage(
                [
                    ['parent', $child['id']],
                    ['publish', 1],
                    ['approval', 1]
                ],
                $data['read']['config']['child_limit'],
                $data['read']['config']['child_paginate'] ? true : false,
                [
                    [$data['read']['config']['child_order_by'], $data['read']['config']['child_order_type']]
                ]
            );

            $child['medias'] = Page::listMedia(
                [
                    ['page_id', $child['id']],
                    ['publish', 1]
                ],
                $data['read']['config']['media_limit'],
                $data['read']['config']['media_paginate'] ? true : false,
                [
                    [$data['read']['config']['media_order_by'], $data['read']['config']['media_order_type']]
                ]
            );
        }

        if ($data['read']['config']['child_paginate']) {
            $data['number_childs'] = $data['childs']->firstItem();
            $data['childs']->withQueryString();
        }

        // parent
        $orderingDefault = [];
        foreach (config('cmsConfig.module.page.ordering.default') as $key => $value) {
            $orderingDefault[] = [$key, $value];
        }

        $data['parent'] = $data['read']->getParent();
        $data['other_pages'] = Page::listPage(
            [
                ['parent', $data['read']['parent']],
                ['publish', 1],
                ['approval', 1]
            ],
            0,
            false,
            $orderingDefault
        );

        // media
        if ($data['read']['config']['media']) {
            $data['medias'] = Page::listMedia(
                [
                    ['page_id', $data['read']['id']],
                    ['publish', 1]
                ],
                $data['read']['config']['media_limit'],
                $data['read']['config']['media_paginate'] ? true : false,
                [
                    [$data['read']['config']['media_order_by'], $data['read']['config']['media_order_type']]
                ]
            );
            if ($data['read']['config']['media_paginate']) {
                $data['number_medias'] = $data['medias']->firstItem();
                $data['medias']->withQueryString();
            }

            $data['images'] = [];
            $data['videos'] = [];

            foreach ($data['medias'] as $media) {
                $icon[] = $media['icon'];
                if ($media['icon'] == 'image') {
                    $data['images'][] = $media;
                } else {
                    $data['videos'][] = $media;
                }
            }
        }

        // widgets
        $data['widgets'] = Widget::getTypeData(
            [
                ['widget_set', 'page'],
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

        //widget1
        $data['widget'] = Widget::getTypeData(
            [
                ['code', $data['read']['slug']],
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
        $data['tags'] = $data['read']->tags();
        $data['creator'] = $data['read']['createBy']['name'];
        $data['cover'] = $data['read']['cover_src'];
        $data['banner'] = $data['read']['banner_src'];

        // meta data
        $data['meta_title'] = $data['read']->fieldLang()['title'];
        if ($data['read']['seo']['meta_title']) {
            $data['meta_title'] = Str::limit(strip_tags($data['read']['seo']['meta_title']), 69);
        }

        $data['meta_description'] = config('cmsConfig.website.seo.meta_description');
        if ($data['read']['seo']['meta_description']) {
            $data['meta_description'] = $data['read']['seo']['meta_description'];
        } elseif (!$data['read']['seo']['meta_description'] && $data['read']->fieldLang()['intro']) {
            $data['meta_description'] = Str::limit(strip_tags($data['read']->fieldLang()['intro']), 155);
        } elseif (!$data['read']['seo']['meta_description'] && !$data['read']->fieldLang()['intro'] && $data['read']->fieldLang()['content']) {
            $data['meta_description'] = Str::limit(strip_tags($data['read']->fieldLang()['content']), 155);
        }

        $data['meta_keywords'] = config('cmsConfig.website.seo.meta_keywords');
        if ($data['read']['seo']['meta_keywords']) {
            $data['meta_keywords'] = $data['read']['seo']['meta_keywords'];
        }

        // share
        $data['share_facebook'] = "https://www.facebook.com/share.php?u=" . URL::full() .
            "&title=" . $data['read']->fieldLang()['title'] . "";
        $data['share_twitter'] = 'https://twitter.com/intent/tweet?text=' .
            str_replace('#', '', $data['read']->fieldLang()['title']) . '&url=' . URL::full();
        $data['share_whatsapp'] = "whatsapp://send?text=" . $data['read']->fieldLang()['title'] .
            " " . URL::full() . "";
        $data['share_linkedin'] = "https://www.linkedin.com/shareArticle?mini=true&url=" .
            URL::full() . "&title=" . $data['read']->fieldLang()['title'] . "&source=" . request()->root() . "";
        $data['share_pinterest'] = "https://pinterest.com/pin/create/bookmarklet/?media=" .
            $data['cover'] . "&url=" . URL::full() . "&is_video=false&description=" . $data['read']->fieldLang()['title'] . "";

        $blade = 'detail';
        if ($data['read']['template_id']) {
            $blade = 'custom.' . Str::replace('.blade.php', '', $data['read']['template']['filename']);
        } elseif (!$data['read']['template_id'] && $data['parent'] && $data['parent']['template_child_id']) {
            $blade = 'custom.' . Str::replace('.blade.php', '', $data['parent']['templateChild']['filename']);
        } elseif (!$data['read']['template_id'] && $data['parent'] && $data['parent']['template_id']) {
            $blade = 'custom.' . Str::replace('.blade.php', '', $data['parent']['template']['filename']);
        }

        // record hits
        Page::updatePage_recordHits(['id' => $data['read']['id']]);

        return view('web.pages.' . $blade, compact('data'), [
            'title' => $data['read']->fieldLang()['title'],
            'breadcrumbs' => [
                $data['read']->fieldLang()['title'] => ''
            ],
        ]);
    }

    /**
     * API
     * =========================================================================
     */
}