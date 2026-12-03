<?php

namespace App\Http\Controllers\Page;

use App\Base\BaseController;
use App\Facades\Master;
use App\Facades\Page;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Page\PageRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PageController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.page.active')) {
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
            'publish',
            'only_direct_children',
            'parent_id',
        ]);

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        if ($request->input('only_direct_children') != null && !$request->input('parent_id')) {
            $this->output['params']['filter'][] = ['parent', 0];
        }

        if ($request->input('parent_id') != null && $request->input('parent_id') != 0){
            $this->output['params']['filter']['parent_id'] = $request->input('parent_id');
        }

        foreach (config('cmsConfig.module.page.ordering.default') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        $data['pages'] = Page::listPage(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['pages']->firstItem();
        $data['pages']->withQueryString();

        return view('apps.pages.list', compact('data'), [
            'title' => __('page.name'),
            'breadcrumbs' => [
                __('page.name') => ''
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

        $this->output['params']['filter'][] = ['publish', 1];
        $this->output['params']['filter'][] = ['approval', 1];

        if ($request->input('detail') != null) {
            $this->output['params']['filter'][] = ['detail', 1];
        }

        $pages = Page::listPage(
            $this->output['params']['filter'],
            5,
            false,
            $this->output['params']['orderBy']
        );
        $mapping = [];
        foreach ($pages as $key => $value) {
            $mapping[] = [
                'id' => $value['id'],
                'title' => $value->fieldLang()['title']
            ];
        }

        $this->output['data'] = $mapping;

        return $this->done()->output;;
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
        $parent = $request->input('parent', '');
        if ($parent != '') {
            $data['parent'] = Page::getPageModel($parent);
            if (!$data['parent']) {
                return abort(404);
            }

            if ($data['parent'] && (!Auth::user()->hasRole('webdev|super') && !$data['parent']['config']['child_create'])) {
                return abort(403);
            }
        }

        $data['languages'] = $this->listLanguage();
        $data['templates'] = Master::listTemplate([['module', 'page']], 0, false);

        return view('apps.pages.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('page.name')
            ]),
            'routeBack' => route('page.list'),
            'breadcrumbs' => [
                __('page.name') => route('page.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     *
     * @param App\Http\Requests\Page\PageRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(PageRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['detail'] = (bool)$request->input('detail');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        // $input['query'] = $request->query();

        $data = Page::createPage($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'page',
                'subsection' => 'create',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('page.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('page.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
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
        $data['page'] = Page::getPageModel(['id' => $id]);
        if (!$data['page'])
            return abort(404);

        $data['languages'] = $this->listLanguage();
        $data['templates'] = Master::listTemplate([['module', 'page']], 0, false);

        if ($data['page']['parent'] != 0) {
            $data['parent'] = Page::getPageModel(['id' => $data['page']['parent']]);
        }

        if ($data['page']->tags()->count() > 0) {
            foreach ($data['page']->tags as $key => $value) {
                $tags[$key] = $value['tags']->fieldLang()['name'];
            }

            $data['tags'] = implode(',', $tags);
        }

        return view('apps.pages.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('page.name')
            ]),
            'routeBack' => route('page.list'),
            'breadcrumbs' => [
                __('page.name') => route('page.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     *
     * @param App\Http\Requests\Page\PageRequest $request
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(PageRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['detail'] = (bool)$request->input('detail');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        // $input['query'] = $request->query();
        $oldData = Page::getPage($id);

        $data = Page::updatePage($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'page',
                'subsection' => 'update',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('page.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('page.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
    }

    /**
     * Publish
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Request $request, int $id): RedirectResponse
    {
        $page = Page::getPageModel(['id' => $id]);

        if ($page->menu()->count() > 0 || $page->widgets()->count() > 0) {
            return redirect()->back()->with('failed', __('alert.text.data_have_relation', [
                'attribute' => __('page.name')
            ]));
        }

        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$page['publish'];
        $data = Page::updatePage_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'page',
                'subsection' => $data['publish'] ? 'publish' : 'draft',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('page.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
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
        $input['updated_by'] = Auth::user()['id'];
        $input['approval'] = $approval;
        $data = Page::updatePage_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'page',
                'subsection' => $data['approval'] == 1 ? 'approved' : ($data['approval'] == 2 ? 'need_approval' : 'rejected'),
                'attribute' => [
                    'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                    'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('page.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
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
        $data = Page::updatePage_ResetPosition();
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'page',
                'subsection' => 'reset_position',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('page.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
    }

    /**
     * Position
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @param string position
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $id, string $position): RedirectResponse
    {
        $input['updated_by'] = Auth::user()['id'];
        $data = Page::updatePage_Position($id, $position, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'page',
                'subsection' => 'position_'.$position,
                'attribute' => [
                    'icon' => $position == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('page.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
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
        $oldData = Page::getPage($id);
        $delete = Page::forceDeletePage(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'page',
                'subsection' => 'delete',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('page.name')
            ]));
        } else {
            $this->setError(Page::error());
        }

        return $this->done()->output;
    }
}
