<?php

namespace App\Http\Controllers\User;

use App\Base\BaseController;
use App\Facades\User\User;
use App\Facades\User\UserAcl;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\User\RoleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RoleController extends BaseController
{
    /**
     * List
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View
     */
    public function list(Request $request): View
    {
        $this->buildParams();

        $data['roles'] = UserAcl::listRole(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['roles']->firstItem();
        $data['roles']->withQueryString();

        return view('apps.users.role.list', compact('data'), [
            'title' => __('user.role.name'),
            'breadcrumbs' => [
                __('user.menu.user_management') => '',
                __('user.role.name') => ''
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
        $data['permissions'] = UserAcl::listPermissionTree();

        return view('apps.users.role.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('user.role.name')
            ]),
            'routeBack' => route('user.role.list', $request->query()),
            'breadcrumbs' => [
                __('user.menu.user_management') => '',
                __('user.role.name') => route('user.role.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\User\RoleRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(RoleRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['with_permission'] = (bool)$request->input('with_permission');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();

        if ($input['with_permission'] == 0) {
            $input['permissions'] = [];
        }
        
        $data = UserAcl::createRole($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'role',
                'subsection' => 'create_role',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('user.role.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('user.role.name')
            ]));
        }

        return redirect()->back()->with('failed', UserAcl::error());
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
        $data['role'] = UserAcl::getRole([
            ['id', $id],
            'with' => 'permissions'
        ]);
        if (!$data['role'])
            return abort(404);

        $data['permissions'] = UserAcl::listPermissionTree();
        $data['permission_ids'] = [];
        foreach ($data['role']['permissions'] as $key => $value) {
            $data['permission_ids'][$key] = $value['name'];
        }

        return view('apps.users.role.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('user.role.name')
            ]),
            'routeBack' => route('user.role.list', $request->query()),
            'breadcrumbs' => [
                __('user.menu.user_management') => '',
                __('user.role.name') => route('user.role.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\User\RoleRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(RoleRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['with_permission'] = (bool)$request->input('with_permission');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = UserAcl::getRole($id);

        if ($input['with_permission'] == 0) {
            $input['permissions'] = [];
        }
        
        $data = UserAcl::updateRole($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'role',
                'subsection' => 'update_role',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('user.role.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('user.role.name')
            ]));
        }

        return redirect()->back()->with('failed', UserAcl::error());
    }

    /**
     * Delete
     * 
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function delete(int $id)
    {
        $oldData = UserAcl::getRole($id);
        $delete = UserAcl::deleteRole($id);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'role',
                'subsection' => 'delete_role',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('user.role.name')
            ]));
        } else {
            $this->setError(UserAcl::error());
        }
        
        return $this->done()->output;
    }
}
