<?php

namespace App\MainCms\Controllers\Member;

use App\Base\BaseController;
use App\Facades\User\User;
use App\MainCms\Facades\Member;
use App\MainCms\Requests\Member\CompanyIndustryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CompanyIndustryController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.member.active_childs.company_industry')) {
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
        Member::updateIndustryCount();

        $this->buildParams();

        $data['industries'] = Member::listIndustry(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['industries']->firstItem();
        $data['industries']->withQueryString();

        return view('apps.members.industry.list', compact('data'), [
            'title' => __('member.industry.name'),
            'breadcrumbs' => [
                __('member.name') => '',
                __('member.industry.name') => '',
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

        return view('apps.members.industry.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('member.industry.name'),
            ]),
            'routeBack' => route('member.company_industry.list', $request->query()),
            'breadcrumbs' => [
                __('member.name') => '',
                __('member.industry.name') => route('member.company_industry.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     *
     * @param \App\MainCms\Requests\Member\CompanyIndustryRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CompanyIndustryRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool) $request->input('multiple_lang');
        $input['locked'] = (bool) $request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();

        $data = Member::createIndustry($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'member',
                'subsection' => 'create_company_industry',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success',
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('member.company_industry.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('member.industry.name'),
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
        $data['industry'] = Member::getIndustryModel(['id' => $id]);
        if (!$data['industry']) {
            return abort(404);
        }

        $data['languages'] = $this->listLanguage();

        return view('apps.members.industry.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('member.industry.name'),
            ]),
            'routeBack' => route('member.company_industry.list', $request->query()),
            'breadcrumbs' => [
                __('member.name') => '',
                __('member.industry.name') => route('member.company_industry.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     *
     * @param \App\MainCms\Requests\Member\CompanyIndustryRequest $request
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(CompanyIndustryRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool) $request->input('multiple_lang');
        $input['locked'] = (bool) $request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Member::getIndustry($id);

        $data = Member::updateIndustry($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'member',
                'subsection' => 'update_company_industry',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main',
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('member.company_industry.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('member.industry.name'),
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
        $oldData = Member::getIndustry($id);
        $delete = Member::forceDeleteIndustry([['id', $id]]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'member',
                'subsection' => 'delete_company_industry',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger',
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('member.industry.name'),
            ]));
        } else {
            $this->setError(Member::error());
        }

        return $this->done()->output;
    }
}
