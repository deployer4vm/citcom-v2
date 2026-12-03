<?php

namespace App\Http\Controllers\Content;

use App\Base\BaseController;
use App\Facades\Content;
use App\Facades\Master;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Content\ContentCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContentCategoryController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.content.active_childs.category')) {
            return abort(404);
        }
    }

    /**
     * List
     *
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     *
     * @return \Illuminate\View\View
     */
    public function list(Request $request, int $sectionId): View
    {
        $this->buildParams(true, [
            'publish'
        ]);

        $data['section'] = Content::getSectionModel(['id' => $sectionId]);
        if (!$data['section'] || $data['section'] && !$data['section']['config']['category']) {
            return abort(404);
        }

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        $this->output['params']['filter'][] = ['section_id', $sectionId];
        $this->output['params']['orderBy'][] = [
            $data['section']['config']['category_order_by'],
            $data['section']['config']['category_order_type']
        ];

        $data['categories'] = Content::listCategory(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['categories']->firstItem();
        $data['categories']->withQueryString();

        return view('apps.contents.category.list', compact('data'), [
            'title' => $data['section']->fieldLang()['name'].' - '.__('content.category.data.name'),
            'routeBack' => route('content.section.list'),
            'breadcrumbs' => [
                __('content.name') => '',
                __('content.section.data.name') => route('content.section.list'),
                __('content.category.data.name') => ''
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

        $category = Content::listCategory(
            $this->output['params']['filter'],
            5,
            false,
            $this->output['params']['orderBy']
        );
        $mapping = [];
        foreach ($category as $key => $value) {
            $mapping[] = [
                'id' => $value['id'],
                'title' => $value->fieldLang()['name']
            ];
        }

        $this->output['data'] = $mapping;

        return $this->done()->output;;
    }

    /**
     * Create
     *
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     *
     * @return \Illuminate\View\View
     */
    public function create(Request $request, int $sectionId): View
    {
        $data['section'] = Content::getSectionModel(['id' => $sectionId]);
        if (!$data['section'] || $data['section'] && !$data['section']['config']['category']) {
            return abort(404);
        }

        $data['languages'] = $this->listLanguage();
        $data['templates'] = Master::listTemplate([
            ['module', 'content_category'],
            0,
            false
        ]);

        return view('apps.contents.category.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('content.category.name')
            ]),
            'routeBack' => route('content.section.category.list', ['sectionId' => $sectionId]),
            'breadcrumbs' => [
                __('content.name') => '',
                __('content.category.data.name') => route('content.section.category.list', ['sectionId' => $sectionId]),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     *
     * @param App\Http\Requests\Content\ContentCategoryRequest $request
     * @param int $sectionId
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ContentCategoryRequest $request, int $sectionId): RedirectResponse
    {
        $input = $request->all();
        $input['section_id'] = $sectionId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['detail'] = (bool)$request->input('detail');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = ['sectionId' => $sectionId];

        $data = Content::createCategory($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'content',
                'subsection' => 'create_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('content.section.category.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('content.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Edit
     *
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $id
     *
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $sectionId, int $id): View
    {
        $data['section'] = Content::getSection([
            'id' ,$sectionId,
            'append' => ['field_lang']
        ]);
        $data['category'] = Content::getCategoryModel(['id' => $id]);
        if (!$data['section'] && !$data['category'])
            return abort(404);

        $data['languages'] = $this->listLanguage();
        $data['templates'] = Master::listTemplate([
            ['module', 'content_category'],
            0,
            false
        ]);

        return view('apps.contents.category.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('content.category.name')
            ]),
            'routeBack' => route('content.section.category.list', ['sectionId' => $sectionId]),
            'breadcrumbs' => [
                __('content.name') => '',
                __('content.category.data.name') => route('content.section.category.list', ['sectionId' => $sectionId]),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     *
     * @param App\Http\Requests\ContentCategoryRequest $request
     * @param int $sectionId
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ContentCategoryRequest $request, int $sectionId, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['section_id'] = $sectionId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['detail'] = (bool)$request->input('detail');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = ['sectionId' => $sectionId];
        $oldData = Content::getCategory($id);

        $data = Content::updateCategory($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => 'update_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('content.section.category.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('content.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Publish
     *
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Request $request, int $sectionId, int $id): RedirectResponse
    {
        $category = Content::getCategoryModel(['id' => $id]);

        if ($category->posts()->count() > 0 || $category->menu()->count() > 0 || $category->widgets()->count() > 0) {
            return redirect()->back()->with('failed', __('alert.text.data_have_relation', [
                'attribute' => __('content.category.name')
            ]));
        }

        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$category['publish'];
        $data = Content::updateCategory_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => ($data['publish'] ? 'publish' : 'draft').'_category',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Approval
     *
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $id
     * @param int $approval
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approval(Request $request, int $sectionId, int $id, int $approval): RedirectResponse
    {
        $input['updated_by'] = Auth::user()['id'];
        $input['approval'] = $approval;
        $data = Content::updateCategory_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => ($data['approval'] == 1 ? 'approved' : ($data['approval'] == 2 ? 'need_approval' : 'rejected')).'_category',
                'attribute' => [
                    'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                    'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

     /**
     * Publish
     *
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function positionDrag(Request $request, int $sectionId)
    {
        $i = 0;

        foreach ($request->data as $value) {
            $i++;
            Content::updateCategory_PositionDrag([['section_id', $sectionId], ['id', $value]], $i);
        }
    }

    /**
     * Reset Position
     *
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPosition(Request $request, int $sectionId): RedirectResponse
    {
        $data = Content::updateCategory_ResetPosition($sectionId);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'reset_position_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Position
     *
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $id
     * @param int position
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $sectionId, int $id, int $position): RedirectResponse
    {
        $data = Content::updateCategory_Position([['section_id', $sectionId], ['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'position_category'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Force Delete
     *
     * @param int $sectionId
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $sectionId, int $id)
    {
        $oldData = Content::getCategory($id);
        $delete = Content::forceDeleteCategory([['id', $id]]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'delete_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('content.category.name')
            ]));
        } else {
            $this->setError(Content::error());
        }

        return $this->done()->output;
    }
}
