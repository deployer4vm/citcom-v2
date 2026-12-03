<?php

namespace App\MainCms\Controllers\Member;

use App\Base\BaseController;
use App\Facades\User\User;
use App\MainCms\Facades\Member;
use App\MainCms\Requests\Member\CompanyCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CompanyCategoryController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.member.active_childs.company_category')) {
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
        Member::updateCategoryCount();

        $this->buildParams();

        $data['categories'] = Member::listCategory(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['categories']->firstItem();
        $data['categories']->withQueryString();

        return view('apps.members.category.list', compact('data'), [
            'title' => __('member.category.name'),
            'breadcrumbs' => [
                __('member.name') => '',
                __('member.category.name') => '',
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

        $data['languages'] = $this->listLanguage();

        return view('apps.members.category.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('member.category.name'),
            ]),
            'routeBack' => route('member.company_category.list', $request->query()),
            'breadcrumbs' => [
                __('member.name') => '',
                __('member.category.name') => route('member.company_category.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     *
     * @param \App\MainCms\Requests\Member\CompanyCategoryRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CompanyCategoryRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool) $request->input('multiple_lang');
        $input['locked'] = (bool) $request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();

        $data = Member::createCategory($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'member',
                'subsection' => 'create_company_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success',
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('member.company_category.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('member.category.name'),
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
        $data['category'] = Member::getCategoryModel(['id' => $id]);
        if (!$data['category']) {
            return abort(404);
        }

        $data['languages'] = $this->listLanguage();

        return view('apps.members.category.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('member.category.name'),
            ]),
            'routeBack' => route('member.company_category.list', $request->query()),
            'breadcrumbs' => [
                __('member.name') => '',
                __('member.category.name') => route('member.company_category.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     *
     * @param \App\MainCms\Requests\Member\CompanyCategoryRequest $request
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(CompanyCategoryRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool) $request->input('multiple_lang');
        $input['locked'] = (bool) $request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Member::getCategory($id);

        $data = Member::updateCategory($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'member',
                'subsection' => 'update_company_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main',
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('member.company_category.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('member.category.name'),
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
        $oldData = Member::getCategory($id);
        $delete = Member::forceDeleteCategory([['id', $id]]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'member',
                'subsection' => 'delete_company_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger',
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('member.category.name'),
            ]));
        } else {
            $this->setError(Member::error());
        }

        return $this->done()->output;
    }
}
