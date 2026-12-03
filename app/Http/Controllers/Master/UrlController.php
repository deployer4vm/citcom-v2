<?php

namespace App\Http\Controllers\Master;

use App\Base\BaseController;
use App\Facades\Master;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Master\UrlRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Str;

class UrlController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.master.active_childs.url')) {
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
        $this->buildParams();

        if ($request->input('module') != null) {
            $this->output['params']['filter'][]['module'] = $request->input('module');
        }

        $data['urls'] = Master::listUrl(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['urls']->firstItem();
        $data['urls']->withQueryString();

        $data['modules'] = Master::listUrlModule();

        return view('apps.masters.url.list', compact('data'), [
            'title' => __('master.url.name'),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.url.name') => ''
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
        $data['modules'] = Master::listUrlModule();

        return view('apps.masters.url.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('master.url.name')
            ]),
            'routeBack' => route('master.url.list', $request->query()),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.url.name') => route('master.url.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Master\UrlRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(UrlRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['slug'] = Str::slug($request->slug, '-');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        
        $data = Master::createUrl($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'url',
                'subsection' => 'create_url',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('master.url.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('master.url.name')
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
        $data['url'] = Master::getUrl([
            ['id', $id]
        ]);
        if (!$data['url'])
            return abort(404);

        $data['modules'] = Master::listUrlModule();

        return view('apps.masters.url.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('master.url.name')
            ]),
            'routeBack' => route('master.url.list', $request->query()),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.url.name') => route('master.url.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Master\UrlRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UrlRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['slug'] = Str::slug($request->slug, '-');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Master::getUrl($id);
        
        $data = Master::updateUrl($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'url',
                'subsection' => 'update_url',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('master.url.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('master.url.name')
            ]));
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
        $oldData = Master::getUrl($id);
        $delete = Master::forceDeleteUrl(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'url',
                'subsection' => 'delete_url',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('master.url.name')
            ]));
        } else {
            $this->setError(Master::error());
        }
        
        return $this->done()->output;
    }
}
