<?php

namespace App\MainCms\Controllers\Member;

use App\Base\BaseController;
use App\Facades\User\User;
use App\MainCms\Facades\Member;
use App\MainCms\Models\City;
use App\MainCms\Models\Province;
use App\MainCms\Requests\Member\MemberRequest;
use DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\MainCms\Mail\ApprovalNotification;
use Illuminate\Support\Facades\Mail;
use App\MainCms\Exports\Member\MemberExport;
use Exception;

class MemberController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.member.active')) {
            return abort(404);
        }
    }

    /**
     * List
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\View\View
     */
    public function list(Request $request): View
    {
        $this->buildParams(true, [
            'approval',
            'category_id',
            'stack_id',
        ]);

        if ($request->input('approval') != null) {
            $this->output['params']['filter'][] = ['approval', $request->input('approval')];
        }

        if ($request->input('category_id') != null) {
            $this->output['params']['filter']['category_id'] = $request->input('category_id');
        }

        if ($request->input('stack_id') != null) {
            $this->output['params']['filter']['stack_id'] = $request->input('stack_id');
        }

        if ($request->get('order_by')) {
            unset($this->output['params']['filter'][0]);
            unset($this->output['params']['filter'][1]);
            $this->output['params']['orderBy'][] = [$request->get('order_by'), $request->get('order_type')];
        } else {
            foreach (config('cmsConfig.module.member.ordering.default') as $key => $value) {
                $this->output['params']['orderBy'][] = [$key, $value];
            }
        }

        if (Auth::user()->hasRole('member')) {
            $this->output['params']['filter']['user_id'] = Auth::user()['id'];
        }

        $data['members'] = Member::listMember(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );

        $data['no'] = $data['members']->firstItem();
        $data['members']->withQueryString();

        $data['categories'] = Member::listCategory([], 0, false);
        $data['stacks'] = Member::listStack([], 0, false, ['created_at', 'ASC']);

        return view('apps.members.list', compact('data'), [
            'title' => __('member.name'),
            'breadcrumbs' => [
                __('member.name') => '',
            ],
        ]);
    }

    /**
     * List (Autocomplete)
     *
     * @param \Illuminate\Http\Request $request
     */
    public function listAutoComplete(Request $request)
    {
        $this->buildParams();

        $this->output['params']['filter'][] = ['approval', 1];

        if ($request->input('detail') != null) {
            $this->output['params']['filter'][] = ['detail', 1];
        }

        $member = Member::listMember(
            $this->output['params']['filter'],
            5,
            false,
            $this->output['params']['orderBy']
        );
        $mapping = [];
        foreach ($member as $key => $value) {
            $mapping[] = [
                'id' => $value['id'],
                'title' => $value->fieldLang()['company_name'],
            ];
        }

        $this->output['data'] = $mapping;

        return $this->done()->output;
    }

    /**
     * Create
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\View\View
     */
    public function create(Request $request): View
    {

        $data['languages'] = $this->listLanguage();
        $data['categories'] = Member::listCategory(
            [],
            0,
            false
        );

        $orderBy = [];
        foreach (config('cmsConfig.module.member.ordering.default') as $key => $value) {
            $orderBy[] = [$key, $value];
        }

        $data['stacks'] = Member::listStack(
            [],
            0,
            false,
            $orderBy
        );

        $data['industries'] = Member::listIndustry(
            [],
            0,
            false
        );

        $data['provinces'] = Province::all();
        $data['cities'] = City::all();

        return view('apps.members.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('member.name'),
            ]),
            'routeBack' => route('member.list'),
            'breadcrumbs' => [
                __('member.name') => route('member.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     *
     * @param \App\MainCms\Requests\Member\MemberRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(MemberRequest $request): RedirectResponse
    {
        $input = $request->all();

        $input['multiple_lang'] = (bool) $request->input('multiple_lang');
        $input['locked'] = (bool) $request->input('locked');
        $input['detail'] = $request->input('detail') ? (bool) $request->input('detail') : true;
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();

        $data = Member::createMember($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'member',
                'subsection' => 'create_member',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success',
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('member.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('member.name'),
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /**
     * Edit
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     *
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $id): View
    {
        $data['member'] = Member::getMemberModel(['id' => $id]);
        if (!$data['member']) {
            return abort(404);
        }

        $data['languages'] = $this->listLanguage();
        $data['categories'] = Member::listCategory(
            [],
            0,
            false
        );
        $data['stacks'] = Member::listStack(
            [],
            0,
            false
        );

        $data['industries'] = Member::listIndustry(
            [],
            0,
            false
        );

        $data['provinces'] = Province::all();
        $data['cities'] = City::all();

        if (!Auth::user()->hasRole('member')) {
            return view('apps.members.form', compact('data'), [
                'title' => __('global.button.edit_attribute', [
                    'attribute' => __('member.name'),
                ]),
                'routeBack' => route('member.list'),
                'breadcrumbs' => [
                    __('member.name') => route('member.list'),
                    __('global.button.edit') => '',
                ],
            ]);
        }

        return view('apps.members.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('member.name'),
            ]),
            'breadcrumbs' => [
                __('member.name') => route('member.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     *
     * @param \App\MainCms\Requests\Member\MemberRequest $request
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(MemberRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool) $request->input('multiple_lang');
        $input['locked'] = (bool) $request->input('locked');
        $input['detail'] = $request->input('detail') ? (bool) $request->input('detail') : true;
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Member::getMember($id);

        $data = Member::updateMember($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'member',
                'subsection' => 'update_member',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main',
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('member.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('member.name'),
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /**
     * Selected
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function selected(Request $request, int $id): RedirectResponse
    {
        $member = Member::getMember($id);

        $input['updated_by'] = Auth::user()['id'];
        $input['selected'] = !$member['selected'];
        $data = Member::updateMember_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'member',
                'subsection' => ($data['selected'] ? 'selected' : 'unselected') . '_member',
                'attribute' => [
                    'icon' => 'fi fi-rr-star',
                    'color' => $data['selected'] ? 'warning' : 'secondary',
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('member.name'),
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /**
     * Approval
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @param int $approval
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approval(Request $request, int $id, int $approval): RedirectResponse
    {
        if ($approval == 2) {
            $request->validate([
                'reject_note' => 'required',
            ]);
        }
        $input['updated_by'] = Auth::user()['id'];
        $input['approval'] = $approval;
        $input['reject_note'] = $request->reject_note ?? null;
        $member = Member::getMemberModel($id);

        if ($approval == 1) {
            DB::table('users')->where('id', $member['user_id'])->update([
                'active' => 1,
                'active_at' => now(),
            ]);
        }

        if ($approval == 2) {
            DB::table('users')->where('id', $member['user_id'])->update([
                'active' => 0,
                'active_at' => null,
            ]);
        }
        $data = Member::updateMember_Only($id, $input);

        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'member',
                'subsection' => ($data['approval'] == 1 ? 'approved' : ($data['approval'] == 0 ? 'need_approval' : 'rejected')) . '_member',
                'attribute' => [
                    'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 0 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                    'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 0 ? 'secondary' : 'danger'),
                ],
                'content' => $data,
            ]);

            Mail::to($member->user->email)->send(new ApprovalNotification([
                'title' => 'Member Approval',
                'email' => $member->user->email,
                'slug' => $member['slug'],
                'name' => $member->fieldLang()['company_name'],
                'approval' => $approval,
                'reject_note' => $input['reject_note']
            ]));

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('member.name'),
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /**
     * Publish
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function positionDrag(Request $request)
    {
        $i = 0;

        foreach ($request->data as $value) {
            $i++;
            Member::updateMember_PositionDrag([['id', $value]], $i);
        }
    }

    /**
     * Reset Position
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPosition(Request $request): RedirectResponse
    {
        $data = Member::updateMember_ResetPosition();
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'member',
                'subsection' => 'reset_position_member',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary',
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('member.name'),
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /**
     * Position
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @param int position
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $id, int $position): RedirectResponse
    {
        $data = Member::updateMember_Position([['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'member',
                'subsection' => 'position_member' . $request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary',
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('member.name'),
            ]));
        }

        return redirect()->back()->with('failed', Member::error());
    }

    /**
     * Force Delete
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $id)
    {
        $oldData = Member::getMember($id);
        $delete = Member::forceDeleteMember(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'member',
                'subsection' => 'delete_member',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger',
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('member.name'),
            ]));
        } else {
            $this->setError(Member::error());
        }

        return $this->done()->output;
    }

    public function download($id)
    {
        $member = Member::getMemberModel($id);

        if ($member['file_compro']) {
            return response()->download(storage_path('app/public/member/' . $member['file_compro']));
        }
    }

    /**
     * Export
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     */
    public function export(Request $request)
    {
        $this->buildParams(true, [
            '_token',
            'approval',
            'category_id',
            'stack_id',
        ]);

        if ($request->input('approval') != null) {
            $this->output['params']['filter'][] = ['approval', $request->input('approval')];
        }

        if ($request->input('category_id') != null) {
            $this->output['params']['filter']['category_id'] = $request->input('category_id');
        }

        if ($request->input('stack_id') != null) {
            $this->output['params']['filter']['stack_id'] = $request->input('stack_id');
        }

        foreach (config('cmsConfig.module.member.ordering.default') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        if (Auth::user()->hasRole('member')) {
            $this->output['params']['filter']['user_id'] = Auth::user()['id'];
        }

        $data = Member::listMember(
            $this->output['params']['filter'],
            0,
            false,
            $this->output['params']['orderBy']
        );

        if ($data->count() == 0) {
            return back()->with('warning', __('global.data.empty', [
                'attribute' => __('member.name')
            ]));
        }

        $export = new MemberExport($data);
        $filePath = $export->store('DATA MEMBER.xlsx');

        return response()->download(storage_path('app/' . $filePath));
    }

}
