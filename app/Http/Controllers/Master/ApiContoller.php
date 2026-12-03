<?php

namespace App\Http\Controllers\Master;

use App\Base\BaseController;
use App\Facades\Master;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Master\ApiRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ApiContoller extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.master.active_childs.api')) {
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
            $this->output['params']['filter']['active'] = (string)$request->input('active');
        }

        $data['apis'] = Master::listApi(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['apis']->firstItem();
        $data['apis']->withQueryString();

        $data['modules'] = Master::listApiModule();

        return view('apps.masters.api.list', compact('data'), [
            'title' => __('master.api.data.name'),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.api.data.name') => ''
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
        $data['modules'] = Master::listApiModule();

        return view('apps.masters.api.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('master.api.data.name')
            ]),
            'routeBack' => route('master.api.list', $request->query()),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.api.data.name') => route('master.api.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Master\ApiRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ApiRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['active'] = (bool)$request->input('active');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        
        $data = Master::createApi($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'api',
                'subsection' => 'create_api',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('master.api.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('master.api.data.name')
            ]));
        }

        return redirect()->back()->with('failed', Master::error());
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
        $data['api'] = Master::getApi([
            ['id', $id]
        ]);
        if (!$data['api'])
            return abort(404);

        $data['modules'] = Master::listApiModule();

        return view('apps.masters.api.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('master.api.data.name')
            ]),
            'routeBack' => route('master.api.list', $request->query()),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.api.data.name') => route('master.api.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Master\ApiRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ApiRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['active'] = (bool)$request->input('active');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Master::getApi($id);
        
        $data = Master::updateApi($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'api',
                'subsection' => 'update_api',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('master.api.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('master.api.data.name')
            ]));
        }

        return redirect()->back()->with('failed', Master::error());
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
        $api = Master::getApi([
            ['id', $id]
        ]);

        $input['updated_by'] = Auth::user()['id'];
        $input['active'] = !$api['active'];
        $data = Master::updateApi($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'api',
                'subsection' => $data['active'] ? 'activate' : 'inactivate',
                'attribute' => [
                    'icon' => $data['active'] ? 'fi fi-sr-badge-check' : 'fi fi-rs-circle-xmark',
                    'color' => $data['active'] ? 'success' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.'.($input['active'] ? 'activate' : 'inactivate'), [
                'attribute' => __('master.api.data.name')
            ]));
        }

        return redirect()->back()->with('failed', Master::error());
    }

    /**
     * Regenerate
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function regenerate($id): RedirectResponse
    {
        $regenerate = Master::regenerateApi($id);
        if ($regenerate) {
            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'api',
                'subsection' => 'regenarate',
                'attribute' => [
                    'icon' => 'fi fi-rr-refresh',
                    'color' => 'main'
                ],
                'content' => $regenerate,
            ]);
            
            return back()->with('success', __('master.api.alert.regenerate'));
        }

        return redirect()->back()->with('failed', Master::error());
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
        $oldData = Master::getApi($id);
        $delete = Master::forceDeleteApi(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'api',
                'subsection' => 'delete_api',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('master.api.data.name')
            ]));
        } else {
            $this->setError(Master::error());
        }
        
        return $this->done()->output;
    }
}
