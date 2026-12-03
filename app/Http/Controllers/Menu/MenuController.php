<?php

namespace App\Http\Controllers\Menu;

use App\Base\BaseController;
use App\Facades\Menu;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\MenuRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MenuController extends BaseController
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
     * @param int $categoryId
     * 
     * @return \Illuminate\View\View
     */
    public function list(Request $request, $categoryId): View
    {
        $this->buildParams(true, [
            'publish'
        ]);

        $data['category'] = Menu::getCategory($categoryId);
        if (!$data['category']) {
            return abort(404);
        }

        $this->output['params']['filter'][] = ['category_id', $categoryId];
        foreach (config('cmsConfig.module.menu.ordering.default') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        $data['menus'] = Menu::listMenu(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['menus']->firstItem();
        $data['menus']->withQueryString();

        foreach ($data['menus'] as $key => $value) {
            $data['menus'][$key]['menuable'] = Menu::getMenuable($value['id']);
        }

        return view('apps.menu.list', compact('data'), [
            'title' => $data['category']['name'].' - '.__('menu.name'),
            'routeBack' => route('menu.category.list'),
            'breadcrumbs' => [
                __('menu.category.data.name') => route('page.list'),
                __('menu.name') => ''
            ],
        ]);
    }

    /**
     * Create
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $categoryId
     * 
     * @return \Illuminate\View\View
     */
    public function create(Request $request, int $categoryId): View
    {
        $data['category'] = Menu::getCategory($categoryId);
        if (!$data['category']) {
            return abort(404);
        }

        $parent = $request->input('parent', '');
        if ($parent != '') {
            $data['parent'] = Menu::getMenuModel(['id' => $parent]);
            if (!$data['parent']) {
                return abort(404);
            }

            if ($data['parent'] && !$data['parent']['config']['create_child']) {
                return abort(403);
            }

            $data['parent']['menuable'] = Menu::getMenuable($data['parent']['id']);
        }

        if ($parent == '' && !Auth::user()->hasRole('webdev|super')) {
            return abort(403);
        }

        $data['languages'] = $this->listLanguage();

        return view('apps.menu.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('menu.name')
            ]),
            'routeBack' => route('menu.list', ['categoryId' => $categoryId]),
            'breadcrumbs' => [
                __('menu.category.data.name') => route('page.list'),
                __('menu.name') => route('menu.list', ['categoryId' => $categoryId]),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\MenuRequest $request
     * @param int $categoryId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(MenuRequest $request, int $categoryId): RedirectResponse
    {
        $input = $request->all();
        $input['category_id'] = $categoryId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = ['categoryId' => $categoryId];
        
        $data = Menu::createMenu($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'menu',
                'subsection' => 'create',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('menu.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('menu.name')
            ]));
        }

        return redirect()->back()->with('failed', Menu::error());
    }

    /**
     * Edit
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $categoryId
     * @param int $id
     * 
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $categoryId, int $id): View
    {
        $data['category'] = Menu::getCategory($categoryId);
        $data['menu'] = Menu::getMenuModel(['id' => $id]);
        if (!$data['category'] && !$data['menu']) {
            return abort(404);
        }

        if (!Auth::user()->hasRole('webdev|super') && !$data['menu']['config']['edit_public_menu']) {
            return abort(403);
        }

        $data['menuable'] = Menu::getMenuable($id);
        $data['languages'] = $this->listLanguage();

        return view('apps.menu.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('menu.name')
            ]),
            'routeBack' => route('menu.list', ['categoryId' => $categoryId]),
            'breadcrumbs' => [
                __('menu.category.data.name') => route('page.list'),
                __('menu.name') => route('menu.list', ['categoryId' => $categoryId]),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\MenuRequest $request
     * @param int $categoryId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(MenuRequest $request, int $categoryId, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['category_id'] = $categoryId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = ['categoryId' => $categoryId];
        $oldData = Menu::getMenu($id);
        
        $data = Menu::updateMenu($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'menu',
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

            return $this->redirectForm('menu.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('menu.name')
            ]));
        }

        return redirect()->back()->with('failed', Menu::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $categoryId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Request $request, int $categoryId, int $id): RedirectResponse
    {
        $menu = Menu::getMenu($id);

        $input['category_id'] = $categoryId;
        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$menu['publish'];
        $data = Menu::updateMenu_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'menu',
                'subsection' => $data['publish'] ? 'publish' : 'draft',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('menu.name')
            ]));
        }

        return redirect()->back()->with('failed', Menu::error());
    }

    /**
     * Approval
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $categoryId
     * @param int $id
     * @param int $approval
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approval(Request $request, int $categoryId, int $id, int $approval): RedirectResponse
    {
        $input['category_id'] = $categoryId;
        $input['updated_by'] = Auth::user()['id'];
        $input['approval'] = $approval;
        $data = Menu::updateMenu_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'menu',
                'subsection' => $data['approval'] == 1 ? 'approved' : ($data['approval'] == 2 ? 'need_approval' : 'rejected'),
                'attribute' => [
                    'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                    'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('menu.name')
            ]));
        }

        return redirect()->back()->with('failed', Menu::error());
    }

    /**
     * Reset Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $categoryId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPosition(Request $request, int $categoryId): RedirectResponse
    {
        $data = Menu::updateMenu_ResetPosition($categoryId);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'menu',
                'subsection' => 'reset_position',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('menu.name')
            ]));
        }

        return redirect()->back()->with('failed', Menu::error());
    }

    /**
     * Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $categoryId
     * @param int $id
     * @param string position
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $categoryId, int $id, string $position): RedirectResponse
    {
        $input['updated_by'] = Auth::user()['id'];
        $data = Menu::updateMenu_Position($id, $position, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'menu',
                'subsection' => 'position_'.$position,
                'attribute' => [
                    'icon' => $position == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('menu.name')
            ]));
        }

        return redirect()->back()->with('failed', Menu::error());
    }

    /**
     * Force Delete
     * 
     * @param int $categoryId
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $categoryId, int $id)
    {
        $oldData = Menu::getMenu($id);
        $delete = Menu::forceDeleteMenu(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'menu',
                'subsection' => 'delete',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('menu.name')
            ]));
        } else {
            $this->setError(Menu::error());
        }
        
        return $this->done()->output;
    }
}
