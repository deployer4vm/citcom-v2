<?php

namespace App\MainCms\Controllers;

use App\Base\BaseController;

use App\MainCms\Models\City;
use App\MainCms\Models\Province;
use App\MainCms\Facades\Member;
use App\MainCms\Models\Member\Member as modelMember;
use Illuminate\Support\Facades\Cookie;
use App\Facades\Widget;
use App\Facades\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Illuminate\Support\Str;
use DB;
use Illuminate\Pagination\LengthAwarePaginator;

class MemberController extends BaseController
{
    public function __construct()
    {
        if (
            config('cmsConfig.website.system.is_single_page') ||
            !config('cmsConfig.module.member.active')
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
    // public function list(Request $request)
    // {
    //     if (!config('cmsConfig.module.member.active') && !config('cmsConfig.module.member.url_list.member')) {
    //         return redirect()->route('home');
    //     }

    //     $data['cover'] = config('cmsConfig.website.default.content_cover');
    //     $data['banner'] = config('cmsConfig.website.default.content_banner');

    //     $filters['approval'] = 1;

    //     $ordering = [];
    //     foreach (config('cmsConfig.module.member.ordering.default') as $key => $value) {
    //         $ordering[] = [$key, $value];
    //     }

    //     if (isset($request['q']) && $request['q']) {
    //         $filters['q'] = $request['q'];
    //     }

    //     if (isset($request->province_id)) {
    //         $filters['province_id'] = $request->province_id;
    //     }

    //     if (isset($request->city_id)) {
    //         $filters['city_id'] = $request->city_id;
    //     }

    //     if (isset($request->industry_id)) {
    //         $filters['industry_id'] = $request->industry_id;
    //     }

    //     if (isset($request->category_id)) {
    //         $filters['category_id'] = $request->category_id;
    //     }

    //     if (isset($request->stack_id)) {
    //         $filters['stack_id'] = $request->stack_id;
    //     }

    //     $memberIds = $request->cookie('member_ids', []);

    //     if (empty($memberIds)) {
    //         $memberIds = modelMember::pluck('id')->shuffle()->toArray();
    //         Cookie::queue('member_ids', json_encode($memberIds), 60);
    //     }

    //     $total = modelMember::where('approval', 1)->count();

    //     $filters['page'] = $request->input('page', 0);
    //     $filters['rand'] = $memberIds;

    //     $members = Member::listRandMember(
    //         $filters,
    //         10
    //     );

    //     $data['members'] = new LengthAwarePaginator(
    //         $members,
    //         $total,
    //         10,
    //         $filters['page'],
    //         ['path' => $request->url(), 'query' => $request->query()]
    //     );

    //     $data['count'] = $data['members']->count();
    //     $data['total'] = $data['members']->total();
    //     $data['provinces'] = Province::all();
    //     $data['cities'] = City::all();

    //     $data['categories'] = Member::listCategory(
    //         [],
    //         0,
    //         false
    //     );

    //     $data['industries'] = Member::listIndustry(
    //         [],
    //         0,
    //         false
    //     );

    //     $data['stacks'] = Member::listStack(
    //         ['level' => 1],
    //         0,
    //         false
    //     );

    //     $data['header'] = Menu::getMenuModel(['module' => 'member']);

    //     return view('web.members.list', compact('data'), [
    //         'title' => __('member.name'),
    //         'breadcrumbs' => [
    //             __('member.name') => '',
    //         ],
    //     ]);
    // }
    
    public function list(Request $request)
    {
        if (!config('cmsConfig.module.member.active') && !config('cmsConfig.module.member.url_list.member')) {
            return redirect()->route('home');
        }

        $data['cover'] = config('cmsConfig.website.default.content_cover');
        $data['banner'] = config('cmsConfig.website.default.content_banner');

        $filters[] = ['approval', 1];

        $ordering = [];
        foreach (config('cmsConfig.module.member.ordering.default') as $key => $value) {
            $ordering[] = [$key, $value];
        }

        if (isset($request['q']) && $request['q']) {
            $filters['q'] = $request['q'];
        }

        // $data['members'] = modelMember::inRandomOrder()->limit(config('cmsConfig.website.default.content_limit'))->paginate(config('cmsConfig.website.default.content_limit'));

        if (isset($request->province_id)) {
            $filters['province_id'] = $request->province_id;
        }

        if (isset($request->city_id)) {
            $filters['city_id'] = $request->city_id;
        }

        if (isset($request->industry_id)) {
            $filters['industry_id'] = $request->industry_id;
        }

        if (isset($request->category_id)) {
            $filters['category_id'] = $request->category_id;
        }

        if (isset($request->stack_id)) {
            $filters['stack_id'] = $request->stack_id;
        }

        // if ($request->input('page') == 1 || $request->input('page') == null) {
        //     $filters['page'] = true;
        // }

        $data['members'] = Member::listMember(
            $filters,
            config('cmsConfig.website.default.content_limit'),
            true,
            ['position', 'ASC']
        );

        $data['count'] = $data['members']->total();
        $data['provinces'] = Province::all();
        $data['cities'] = City::all();

        $data['categories'] = Member::listCategory(
            [],
            0,
            false
        );

        $data['industries'] = Member::listIndustry(
            [],
            0,
            false
        );

        $data['stacks'] = Member::listStack(
            ['level' => 1],
            0,
            false
        );

        $data['header'] = Menu::getMenuModel(['module' => 'member']);

        return view('web.members.list', compact('data'), [
            'title' => __('member.name'),
            'breadcrumbs' => [
                __('member.name') => '',
            ],
        ]);
    }

    public function listRand(Request $request)
    {
        if (!config('cmsConfig.module.member.active') && !config('cmsConfig.module.member.url_list.member')) {
            return redirect()->route('home');
        }

        $data = [
            'cover' => config('cmsConfig.website.default.content_cover'),
            'banner' => config('cmsConfig.website.default.content_banner'),
            'count' => 0,
            'total' => 0,
            'provinces' => Province::all(),
            'cities' => City::all(),
            'categories' => Member::listCategory([], 0, false),
            'industries' => Member::listIndustry([], 0, false),
            'stacks' => Member::listStack(['level' => 1], 0, false),
            'header' => Menu::getMenuModel(['module' => 'member'])
        ];

        $filters = [
            'approval' => 1,
            'page' => $request->input('page', 1)
        ];

        if ($request->has('q')) {
            $filters['q'] = $request->input('q');
        }

        foreach (['province_id', 'city_id', 'industry_id', 'category_id', 'stack_id'] as $field) {
            if ($request->has($field)) {
                $filters[$field] = $request->input($field);
            }
        }

        $memberIds = json_decode($request->cookie('member_ids', '[]'), true);
        if (empty($memberIds)) {
            $memberIds = modelMember::pluck('id')->shuffle()->toArray();
            Cookie::queue('member_ids', json_encode($memberIds), 60);
        }

        $total = modelMember::where('approval', 1)->count();

        $filters['rand'] = $memberIds;

        $members = Member::listRandMember($filters, 10);

        $paginator = new LengthAwarePaginator(
            $members,
            $total,
            10,
            $filters['page'],
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $data['members'] = $paginator;
        $data['count'] = $paginator->count();
        $data['total'] = $paginator->total();

        return view('web.members.list', compact('data'), [
            'title' => __('member.name'),
            'breadcrumbs' => [
                __('member.name') => '',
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
        $slugPost = $request->route('slugPost');
        $data['read'] = Member::getMemberModel(['slug' => $slugPost]);

        // check
        if (!$data['read'] || $data['read']['approval'] != 1) {
            return redirect()->route('home');
        }

        if (!$data['read']['detail']) {
            return redirect()->route('member.fe.readList');
        }

        // media
        if ($data['read']['config']['media']) {
            $orderBy = $data['read']['config']['media_order_by'] ? $data['read']['config']['media_order_by'] : 'position';
            $orderType = $data['read']['config']['media_order_type'] ? $data['read']['config']['media_order_type'] : 'asc';
            $data['medias'] = Member::listMedia(
                [
                    ['member_id', $data['read']['id']],
                    ['publish', 1]
                ],
                $data['read']['config']['media_limit'],
                $data['read']['config']['media_paginate'] ? true : false,
                [
                    [$orderBy, $orderType]
                ]
            );
            if ($data['read']['config']['media_paginate']) {
                $data['number_medias'] = $data['medias']->firstItem();
                $data['medias']->withQueryString();
            }

            $data['products'] = Member::listMedia(
                [
                    ['member_id', $data['read']['id']],
                    ['publish', 1],
                    ['category', 1]
                ],
                $data['read']['config']['media_limit'],
                $data['read']['config']['media_paginate'] ? true : false,
                [
                    [$orderBy, $orderType]
                ]
            );

            $data['services'] = Member::listMedia(
                [
                    ['member_id', $data['read']['id']],
                    ['publish', 1],
                    ['category', 2]
                ],
                4,
                true,
                [
                    [$orderBy, $orderType]
                ]
            );
        }

        //related member
        // $data['related_member'] = Member::listMember(
        //     [
        //         ['approval', 1],
        //         ['category_id', $data['read']['category_id']],
        //         ['id', '!=', $data['read']['id']]
        //     ],
        //     3,
        //     true,
        //     ['position', 'ASC']
        // );

        //widget
        $data['widget'] = Widget::getTypeData(
            [
                ['widget_set', 'member'],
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
        $data['category'] = $data['read']->category();
        $data['industry'] = $data['read']->industry();
        $data['stack'] = $data['read']->stackDetail();
        $data['custom_fields'] = $data['read']['custom_fields'];
        $data['creator'] = $data['read']['createBy'] ? $data['read']['createBy']['name'] : '';
        $data['cover'] = $data['read']['cover_src'];
        $data['banner'] = $data['read']['banner_src'];

        // meta data
        $data['meta_title'] = $data['read']['company_name'];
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
            "&title=" . $data['read']['company_name'] . "";
        $data['share_twitter'] = 'https://twitter.com/intent/tweet?text=' .
            str_replace('#', '', $data['read']['company_name']) . '&url=' . URL::full();
        $data['share_whatsapp'] = "whatsapp://send?text=" . $data['read']['company_name'] .
            " " . URL::full() . "";
        $data['share_linkedin'] = "https://www.linkedin.com/shareArticle?mini=true&url=" .
            URL::full() . "&title=" . $data['read']['company_name'] . "&source=" . request()->root() . "";
        $data['share_pinterest'] = "https://pinterest.com/pin/create/bookmarklet/?media=" .
            $data['cover'] . "&url=" . URL::full() . "&is_video=false&description=" . $data['read']['company_name'] . "";

        // record hits
        Member::updateMember_recordHits(['id' => $data['read']['id']]);

        if ($request->ajax()) {
            $viewItem = view('web.members.includes.portfolios', compact('data'))->render();
            $viewModal = view('web.members.includes.portfolios-modal', compact('data'))->render();
            return response()->json(['item' => $viewItem, 'modal' => $viewModal]);
        }

        return view('web.members.detail', compact('data'), [
            'title' => $data['read']['company_name'],
            'breadcrumbs' => [
                $data['read']['company_name'] => ''
            ],
        ]);
    }

    public function formDownload(Request $request)
    {
        $member = Member::getMemberModel($request->member_id);

        if ($member['file_compro']) {
            $this->validate(
                $request,
                [
                    'name' => 'required',
                    'email' => 'required',
                    'phone' => 'required'
                ],
                [
                    'name.required' => '*NAMA LENGKAP HARUS DIISI.',
                    'email.required' => '*EMAIL HARUS DIISI.',
                    'phone.required' => '*NOMOR TELEPON HARUS DIISI.'
                ]
            );

            DB::table('member_logs')->insert([
                'member_id' => $request->member_id,
                'name' => $request['name'],
                'email' => $request['email'],
                'phone' => $request['phone'],
                'action' => 'download'
            ]);

            return response()->download(storage_path('app/public/member/' . $member['file_compro']));
        } else {
            return response()->json([
                'error' => 'Compro Tidak Ada'
            ]);
        }

    }
    /**
     * API
     * =========================================================================
     */
}