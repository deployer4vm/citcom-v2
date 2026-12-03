<?php

namespace App\Http\Controllers\Gallery;

use App\Base\BaseController;
use App\Facades\Gallery;
use App\Facades\Master;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Gallery\GalleryCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GalleryCategoryController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.gallery.active_childs.category')) {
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
            'publish'
        ]);

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        foreach (config('cmsConfig.module.gallery.ordering.default_category') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        $data['categories'] = Gallery::listCategory(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['categories']->firstItem();
        $data['categories']->withQueryString();

        return view('apps.galleries.category.list', compact('data'), [
            'title' => __('gallery.name').' - '.__('gallery.category.data.name'),
            'routeBack' => route('gallery.album.list'),
            'breadcrumbs' => [
                __('gallery.name') => '',
                __('gallery.category.data.name') => ''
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

        $category = Gallery::listCategory(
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
     * get template list
     */
    private function getTemplateList()
    {
        $templates = Master::listTemplate(
            [
                ['module', ['gallery_category']]
            ], 
            0, 
            false
        );
        $setListTemplates = [
            'list' => [],
            'detail' => [],
        ];

        foreach ($templates as $key => $value) {
            if ($value['type'] == 'list') {
                $setListTemplates['list'][] = $value;
            }

            if ($value['type'] == 'detail') {
                $setListTemplates['detail'][] = $value;
            }
        }

        return $setListTemplates;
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
        $data['templates'] = $this->getTemplateList();

        return view('apps.galleries.category.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('gallery.category.name')
            ]),
            'routeBack' => route('gallery.category.list', $request->query()),
            'breadcrumbs' => [
                __('gallery.name') => '',
                __('gallery.category.data.name') => route('gallery.category.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Gallery\GalleryCategoryRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(GalleryCategoryRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['detail'] = (bool)$request->input('detail');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        
        $data = Gallery::createCategory($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'gallery',
                'subsection' => 'create_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('gallery.category.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('gallery.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
        $data['category'] = Gallery::getCategoryModel(['id' => $id]);
        if (!$data['category'])
            return abort(404);

        $data['languages'] = $this->listLanguage();
        $data['templates'] = $this->getTemplateList();

        return view('apps.galleries.category.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('gallery.category.name')
            ]),
            'routeBack' => route('gallery.category.list', $request->query()),
            'breadcrumbs' => [
                __('gallery.name') => '',
                __('gallery.category.data.name') => route('gallery.category.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Gallery\GalleryCategoryRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(GalleryCategoryRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['detail'] = (bool)$request->input('detail');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Gallery::getCategory($id);
        
        $data = Gallery::updateCategory($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'gallery',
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

            return $this->redirectForm('gallery.category.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
        $category = Gallery::getCategoryModel(['id' => $id]);

        if ($category->albums()->count() > 0 || $category->menu()->count() > 0 || $category->widgets()->count() > 0) {
            return redirect()->back()->with('failed', __('alert.text.data_have_relation', [
                'attribute' => __('gallery.category.name')
            ]));
        }

        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$category['publish'];
        $data = Gallery::updateCategory_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'gallery',
                'subsection' => ($data['publish'] ? 'publish' : 'draft').'_category',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
        $data = Gallery::updateCategory_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'gallery',
                'subsection' => ($data['approval'] ? 'approved' : 'rejected').'_category',
                'attribute' => [
                    'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                    'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
            Gallery::updateCategory_PositionDrag([['id', $value]], $i);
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
        $data = Gallery::updateCategory_ResetPosition();
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'gallery',
                'subsection' => 'reset_position_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
        $data = Gallery::updateCategory_Position([['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'gallery',
                'subsection' => 'position_category_'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.category.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
        $oldData = Gallery::getCategory($id);
        $delete = Gallery::forceDeleteCategory([['id', $id]]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'gallery',
                'subsection' => 'delete_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('gallery.category.name')
            ]));
        } else {
            $this->setError(Gallery::error());
        }
        
        return $this->done()->output;
    }
}
