<?php

namespace App\MainCms\Controllers\Content;

use App\Base\BaseController;
use App\Facades\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class ContentPostController extends BaseController
{
    public function __construct()
    {
        if (
            config('cmsConfig.website.system.is_single_page') ||
            !config('cmsConfig.module.content.active_childs.post')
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
            !config('cmsConfig.module.content.active_childs.post') &&
            !config('cmsConfig.module.content.url_list.post')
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
        foreach (config('cmsConfig.module.content.ordering.default_post') as $key => $value) {
            $ordering[] = [$key, $value];
        }

        $data['posts'] = Content::listPost(
            $filters,
            config('cmsConfig.website.default.content_limit'),
            true,
            $ordering
        );

        return view('web.contents.post.list', compact('data'), [
            'title' => __('content.post.name'),
            'breadcrumbs' => [
                __('content.post.name') => '',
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
        $slugPost = $request->route('slugPost');

        $data['section'] = Content::getSectionModel(['slug' => $slug]);

        if (!$data['section'] || !$data['section']['publish'] || $data['section']['approval'] != 1) {
            return redirect()->route('home');
        }

        $data['read'] = Content::getPostModel(['section_id' => $data['section']['id'], 'slug' => $slugPost]);

        //check
        if (!$data['read'] || !$data['read']['publish'] || $data['read']['approval'] != 1) {
            return redirect()->route('home');
        }

        if ($data['section']->election_enabled) {
            return redirect()->route('content.election.show', ['section' => $data['section']->id])
                ->withFragment('candidate-'.$data['read']->id);
        }

        if (!$data['read']['detail']) {
            return redirect()->route('content.section.read.' . $data['section']['slug']);
        }

        if (!$data['read']['public'] && !Auth::guard()->check()) {
            return redirect()->route('login.fe')->with('warning', __('auth.alert.login_request'));
        }

        $end = $data['read']['publish_end'];
        $now = now()->format('Y-m-d H:i');

        if ($end && $now > $end->format('Y-m-d H:i'))
            return redirect()->route('home');

        // media
        if ($data['read']['config']['media']) {
            $data['medias'] = Content::listPostMedia(
                [
                    ['post_id', $data['read']['id']],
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
        }

        // latest post
        if ($data['section']['config']['post_latest']) {
            $data['latests'] = Content::listPost(
                [
                    ['id', '!=', $data['read']['id']],
                    ['section_id', $data['section']['id']],
                    ['publish', 1],
                    ['approval', 1],
                    ['detail', 1]
                ],
                $data['section']['config']['post_latest_limit'],
                false
            );
            $data['prev'] = Content::listPost(
                [
                    ['id', '<', $data['read']['id']],
                    ['section_id', $data['section']['id']],
                    ['publish', 1],
                    ['approval', 1],
                    ['detail', 1]
                ],
                1,
                false
            );
            $data['next'] = Content::listPost(
                [
                    ['id', '>', $data['read']['id']],
                    ['section_id', $data['section']['id']],
                    ['publish', 1],
                    ['approval', 1],
                    ['detail', 1]
                ],
                1,
                false
            );
            ;
        }

        // relate post
        $data['related'] = Content::listPost(
            [
                ['id', '!=', $data['read']['id']],
                ['section_id', $data['section']['id']],
                ['category_id', $data['read']['category_id']],
                ['publish', 1],
                ['approval', 1],
                ['detail', 1]
            ],
            $data['section']['config']['post_latest_limit'],
            false
        );

        $data['addon_fields'] = $data['read']['addon_fields'];
        $data['custom_fields'] = $data['read']['custom_fields'];
        $data['tags'] = $data['read']->tags();
        $data['creator'] = $data['read']['posted_by_alias'] ?? $data['read']['createBy']['name'];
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

        $blade = 'post.detail';
        if ($data['read']['template_id']) {
            $blade = 'post.custom.' . Str::replace('.blade.php', '', $data['read']['template']['filename']);
        } elseif (!$data['read']['template_id'] && $data['read']['section']['template_detail_post_id']) {
            $blade = 'section.detail.' . Str::replace('.blade.php', '', $data['section']['templateDetailPost']['filename']);
        }

        // record hits
        Content::updatePost_recordHits(['id' => $data['read']['id']]);

        return view('web.contents.' . $blade, compact('data'), [
            'title' => $data['section']->fieldLang()['name'] . ' - ' . $data['read']->fieldLang()['title'],
            'breadcrumbs' => [
                $data['section']->fieldLang()['name'] => route('content.section.read.' . $data['section']['slug']),
                $data['read']->fieldLang()['title'] => ''
            ],
        ]);
    }
}
