<?php

namespace App\Http\Controllers\Menu;

use App\Base\BaseController;
use App\Facades\Menu;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\MenuCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MenuCategoryController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.menu.active')) {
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
            'active'
        ]);

        if ($request->input('active') != null) {
            $this->output['params']['filter'][] = ['active', $request->input('active')];
        }

        $data['categories'] = Menu::listCategory(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['categories']->firstItem();
        $data['categories']->withQueryString();

        return view('apps.menu.category.list', compact('data'), [
            'title' => __('menu.category.name'),
            'breadcrumbs' => [
                __('menu.menu.manage') => '',
                __('menu.category.data.name') => ''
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
        return view('apps.menu.category.form', [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('menu.category.name')
            ]),
            'routeBack' => route('menu.category.list', $request->query()),
            'breadcrumbs' => [
                __('menu.menu.manage') => '',
                __('menu.category.data.name') => route('menu.category.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Menu\MenuCategoryRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(MenuCategoryRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['active'] = (bool)$request->input('active');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        
        $data = Menu::createCategory($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'menu',
                'subsection' => 'create_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('menu.category.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('menu.category.data.name')
            ]));
        }

        return redirect()->back()->with('failed', Menu::error());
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
        $data['category'] = Menu::getCategory([
            ['id', $id]
        ]);
        if (empty($data['category']))
            return abort(404);

        return view('apps.menu.category.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('menu.category.data.name')
            ]),
            'routeBack' => route('menu.category.list', $request->query()),
            'breadcrumbs' => [
                __('menu.menu.manage') => '',
                __('menu.category.data.name') => route('menu.category.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Menu\MenuCategoryRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(MenuCategoryRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['active'] = (bool)$request->input('active');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Menu::getCategory($id);
        
        $data = Menu::updateCategory($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'menu',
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

            return $this->redirectForm('menu.category.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('menu.category.data.name')
            ]));
        }

        return redirect()->back()->with('failed', Menu::error());
    }

    /**
     * Activate
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function activate(Request $request, int $id): RedirectResponse
    {
        $api = Menu::getCategory([
            ['id', $id]
        ]);

        $input['updated_by'] = Auth::user()['id'];
        $input['active'] = !$api['active'];
        $data = Menu::updateCategory($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'menu',
                'subsection' => $data['active'] ? 'activate_category' : 'inactivate_category',
                'attribute' => [
                    'icon' => $data['active'] ? 'fi fi-sr-badge-check' : 'fi fi-rs-circle-xmark',
                    'color' => $data['active'] ? 'success' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.'.($input['active'] ? 'activate' : 'inactivate'), [
                'attribute' => __('menu.category.data.name')
            ]));
        }

        return redirect()->back()->with('failed', Menu::error());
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
        $oldData = Menu::getCategory($id);
        $delete = Menu::forceDeleteCategory(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'menu',
                'subsection' => 'delete_category',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('menu.category.data.name')
            ]));
        } else {
            $this->setError(Menu::error());
        }
        
        return $this->done()->output;
    }
}
