<?php

namespace App\MainCms\Controllers\Member;

use App\Base\BaseController;
use App\Facades\User\User;
use App\MainCms\Facades\Member;
use App\MainCms\Requests\Member\CompanyStackRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CompanyStackController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.member.active_childs.company_stack')) {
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
        Member::updateStackCount();

        $this->buildParams();

        if ($request->input('only_direct_children') != null && !$request->input('parent_id')) {
            $this->output['params']['filter'][] = ['parent', 0];
        }

        if ($request->input('parent_id') != null && $request->input('parent_id') != 0) {
            $this->output['params']['filter']['parent_id'] = $request->input('parent_id');
        }

        foreach (config('cmsConfig.module.member.ordering.default_master') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        $data['stacks'] = Member::listStack(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['stacks']->firstItem();
        $data['stacks']->withQueryString();

        return view('apps.members.stack.list', compact('data'), [
            'title' => __('member.stack.name'),
            'breadcrumbs' => [
                __('member.name') => '',
                __('member.stack.name') => '',
            ],
        ]);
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
        $data = [];
        $parent = $request->input('parent', '');
        if ($parent != '') {
            $data['parent'] = Member::getStackModel($parent);
            if (!$data['parent']) {
                return abort(404);
            }

            if ($data['parent'] && (!Auth::user()->hasRole('webdev|super') && !$data['parent']['with_child'])) {
                return abort(403);
            }
        }

        return view('apps.members.stack.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('member.stack.name'),
            ]),
            'routeBack' => route('member.company_stack.list'),
            'breadcrumbs' => [
                __('member.name') => '',
                __('member.stack.name') => route('member.company_stack.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     *
     * @param \App\MainCms\Requests\Member\CompanyStackRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CompanyStackRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['locked'] = (bool) $request->input('locked');
        $input['with_child'] = (bool) $request->input('with_child');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];

        $data = Member::createStack($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'member',
                'subsection' => 'create_company_stack',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success',
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('member.company_stack.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('member.stack.name'),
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
        $data['stack'] = Member::getStackModel(['id' => $id]);
        if (!$data['stack']) {
            return abort(404);
        }

        if ($data['stack']['parent'] != 0) {
            $data['parent'] = Member::getStackModel(['id' => $data['stack']['parent']]);
        }

        return view('apps.members.stack.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('member.stack.name'),
            ]),
            'routeBack' => route('member.company_stack.list'),
            'breadcrumbs' => [
                __('member.name') => '',
                __('member.stack.name') => route('member.company_stack.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     *
     * @param \App\MainCms\Requests\Member\CompanyStackRequest $request
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(CompanyStackRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['locked'] = (bool) $request->input('locked');
        $input['with_child'] = (bool) $request->input('with_child');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $oldData = Member::getStack($id);

        $data = Member::updateStack($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'member',
                'subsection' => 'update_company_stack',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main',
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('member.company_stack.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('member.stack.name'),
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
        $oldData = Member::getStack($id);
        $delete = Member::forceDeleteStack([['id', $id]]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'member',
                'subsection' => 'delete_company_stack',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger',
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('member.stack.name'),
            ]));
        } else {
            $this->setError(Member::error());
        }

        return $this->done()->output;
    }
}
