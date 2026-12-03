<?php

namespace App\MainCms\Controllers\Member;


use App\Base\BaseController;
use App\Facades\User\User;
use App\MainCms\Facades\Member;
use App\MainCms\Requests\Member\MemberMediaRequest;
use DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberMediaController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.member.active_childs.media')) {
            return abort(404);
        }
    }

    /**
     * List
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $memberId
     * 
     * @return \Illuminate\View\View
     */
    public function list(Request $request, int $memberId): View
    {
        $this->buildParams(true, [
            'publish'
        ]);

        $data['member'] = Member::getMemberModel(['id' => $memberId]);
        if (!$data['member'] || $data['member'] && !$data['member']['config']['media']) {
            return abort(404);
        }

        $this->output['params']['filter'][] = ['member_id', $memberId];

        if (isset($request['category'])) {
            $data['category_id'] = $request['category'];
            $data['category_name'] = config('cmsConfig.module.member.media_category')[$request['category']];
        }

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        $this->output['params']['orderBy'][] = [
            $data['member']['config']['media_order_by'],
            $data['member']['config']['media_order_type']
        ];

        $data['medias'] = Member::listMedia(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['medias']->firstItem();
        $data['medias']->withQueryString();

        if (!Auth::user()->hasRole('member')) {
            return view('apps.members.media.list', compact('data'), [
                'title' => $data['member']['company_name'] . ' - ' . __('member.media.name'),
                'routeBack' => route('member.media.listCategory', ['memberId' => $memberId]),
                'breadcrumbs' => [
                    __('member.name') => route('member.list'),
                    __('member.media.name') => ''
                ],
            ]);
        }

        return view('apps.members.media.list', compact('data'), [
            'title' => $data['member']['company_name'] . ' - ' . __('member.media.name'),
            'breadcrumbs' => [
                __('member.name') => route('member.list'),
                __('member.media.name') => ''
            ],
        ]);
    }

    public function listCategory(Request $request, int $memberId): View
    {
        $data['member'] = Member::getMemberModel(['id' => $memberId]);

        return view('apps.members.media.listCategory', compact('data'), [
            'title' => $data['member']['company_name'] . ' - ' . __('member.media.name'),
            'routeBack' => route('member.list'),
            'breadcrumbs' => [
                __('member.name') => route('member.list'),
                __('member.media.name') => ''
            ],
        ]);
    }

    /**
     * Create
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $memberId
     * 
     * @return \Illuminate\View\View
     */
    public function create(Request $request, int $memberId): View
    {
        $data['member'] = Member::getMemberModel(['id' => $memberId]);
        if (!$data['member']) {
            return abort(404);
        }

        if (!Auth::user()->hasRole('webdev|super') && !$data['member']['config']['media_full_action']) {
            return abort(403);
        }

        $data['languages'] = $this->listLanguage();
        $data['category'] = $request['category'] ?? null;

        return view('apps.members.media.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('member.media.name')
            ]),
            'routeBack' => route('member.media.list', ['memberId' => $memberId]) . '?category=' . $request->get('category'),
            'breadcrumbs' => [
                __('member.name') => route('member.list'),
                __('member.media.name') => route('member.media.listCategory', ['memberId' => $memberId]),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param \App\MainCms\Requests\Member\MemberMediaRequest $request
     * @param int $memberId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(MemberMediaRequest $request, int $memberId): RedirectResponse
    {
        $member = Member::getMember($memberId);
        if (!Auth::user()->hasRole('webdev|super') && !$member['config']['media_full_action']) {
            return abort(403);
        }

        $input = $request->all();
        $input['member_id'] = $memberId;
        $input['multiple_lang'] = (bool) $request->input('multiple_lang');
        $input['publish'] = (bool) $request->input('publish');
        $input['locked'] = (bool) $request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = ['memberId' => $memberId, 'category' => $input['category']];

        $data = Member::createMedia($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'member',
                'subsection' => 'create_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('member.media.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('member.media.name')
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /** 
     * Edit
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $memberId
     * @param int $id
     * 
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $memberId, int $id): View
    {
        $data['member'] = Member::getMemberModel(['id' => $memberId]);
        $data['media'] = Member::getMediaModel(['id' => $id]);
        if (!$data['member'] && !$data['media']) {
            return abort(404);
        }

        $data['languages'] = $this->listLanguage();

        return view('apps.members.media.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('member.media.name')
            ]),
            'routeBack' => route('member.media.list', ['memberId' => $memberId]) . '?category=' . $request->get('category'),
            'breadcrumbs' => [
                __('member.name') => route('member.list'),
                __('member.media.name') => route('member.media.listCategory', ['memberId' => $memberId]),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param \App\MainCms\Requests\Member\MemberMediaRequest $request
     * @param int $memberId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(MemberMediaRequest $request, int $memberId, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['member_id'] = $memberId;
        $input['multiple_lang'] = (bool) $request->input('multiple_lang');
        $input['publish'] = (bool) $request->input('publish');
        $input['locked'] = (bool) $request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = ['memberId' => $memberId, 'category' => $input['category']];
        $oldData = Member::getMedia($id);

        $data = Member::updateMedia($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'member',
                'subsection' => 'update_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('member.media.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('member.media.name')
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $memberId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Request $request, int $memberId, int $id): RedirectResponse
    {
        $member = Member::getMember($memberId);
        if (!Auth::user()->hasRole('webdev|super') && !$member['config']['media_full_action']) {
            return abort(403);
        }

        $media = Member::getMedia($id);

        $input['member_id'] = $memberId;
        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$media['publish'];
        $data = Member::updateMedia_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'member',
                'subsection' => ($data['publish'] ? 'publish_' : 'draft') . '_media',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('member.media.name')
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $memberId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function positionDrag(Request $request, int $memberId)
    {
        $i = 0;

        foreach ($request->data as $value) {
            $i++;
            Member::updateMedia_PositionDrag([['member_id', $memberId], ['id', $value]], $i);
        }
    }

    /**
     * Reset Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $memberId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPosition(Request $request, int $memberId): RedirectResponse
    {
        $data = Member::updateMedia_ResetPosition($memberId);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'member',
                'subsection' => 'reset_position_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-refresh',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('member.media.name')
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /**
     * Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $memberId
     * @param int $id
     * @param int position
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $memberId, int $id, int $position): RedirectResponse
    {
        $data = Member::updateMedia_Position([['member_id', $memberId], ['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'member',
                'subsection' => 'position_media_' . $request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('member.media.name')
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /**
     * Force Delete
     * 
     * @param int $memberId
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $memberId, int $id)
    {
        $member = Member::getMember($memberId);
        if (!Auth::user()->hasRole('webdev|super') && !$member['config']['media_full_action']) {
            return abort(403);
        }

        $oldData = Member::getMedia($id);
        $delete = Member::forceDeleteMedia(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'member',
                'subsection' => 'delete_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('member.media.name')
            ]));
        } else {
            $this->setError(Member::error());
        }

        return $this->done()->output;
    }

    public function download($memberId, $id)
    {
        $documentFile = Member::getMediaModel(['member_id' => $memberId, 'id' => $id]);

        return response()->download(storage_path('app/public/' . $documentFile['files']['file']));
    }
}
