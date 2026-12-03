<?php

namespace App\Http\Controllers\Master;

use App\Base\BaseController;
use App\Facades\Master;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Master\TagsRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TagsController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.master.active_childs.tags')) {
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
            'approve',
            'standar'
        ]);

        if ($request->input('approve') != null) {
            $this->output['params']['filter'][] = ['approve', $request->input('approve')];
        }

        if ($request->input('standar') != null) {
            $this->output['params']['filter'][] = ['standar', $request->input('standar')];
        }

        $data['tags'] = Master::listTags(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['tags']->firstItem();
        $data['tags']->withQueryString();

        return view('apps.masters.tags.list', compact('data'), [
            'title' => __('master.tags.name'),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.tags.name') => ''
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

        return view('apps.masters.tags.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('master.tags.name')
            ]),
            'routeBack' => route('master.tags.list', $request->query()),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.tags.name') => route('master.tags.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Master\TagsRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(TagsRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['approve'] = (bool)$request->input('approve');
        $input['standar'] = (bool)$request->input('standar');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        
        $data = Master::createTags($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'tags',
                'subsection' => 'create_tags',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('master.tags.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('master.tags.name')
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
        $data['tags'] = Master::getTagsModel(['id' => $id]);
        
        if (!$data['tags'])
            return abort(404);

        $data['languages'] = $this->listLanguage();

        return view('apps.masters.tags.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('master.tags.name')
            ]),
            'routeBack' => route('master.tags.list', $request->query()),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.tags.name') => route('master.tags.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Master\TagsRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(TagsRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['approve'] = (bool)$request->input('approve');
        $input['standar'] = (bool)$request->input('standar');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Master::getTags($id);
        
        $data = Master::updateTags(['id' => $id], $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'tags',
                'subsection' => 'update_tags',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('master.tags.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('master.tags.name')
            ]));
        }

        return redirect()->back()->with('failed', Master::error());
    }

    /**
     * Approval
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approval(Request $request, int $id): RedirectResponse
    {
        $tags = Master::getTags($id);

        $input['updated_by'] = Auth::user()['id'];
        $input['approve'] = !$tags['approve'];
        $data = Master::updateTags_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'tags',
                'subsection' => $data['approve'] ? 'approved' : 'rejected',
                'attribute' => [
                    'icon' => $data['approve'] ? 'fi fi-rr-check' : 'fi fi-rs-cross',
                    'color' => $data['approve'] ? 'success' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.'.($data['approve'] ? 'approved' : 'rejected'), [
                'attribute' => __('master.tags.name')
            ]));
        }

        return redirect()->back()->with('failed', Master::error());
    }

    /**
     * Standar
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function standar(Request $request, int $id): RedirectResponse
    {
        $tags = Master::getTags($id);

        $input['updated_by'] = Auth::user()['id'];
        $input['standar'] = !$tags['standar'];
        $data = Master::updateTags_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'tags',
                'subsection' => $data['standar'] ? 'standar' : 'not standar',
                'attribute' => [
                    'icon' => $data['standar'] ? 'fi fi-sr-badge-check' : 'fi fi-rs-circle-xmark',
                    'color' => $data['standar'] ? 'main' : 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('master.tags.name')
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
        $oldData = Master::getTags(['id' => $id]);
        $delete = Master::forceDeleteTags(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'tags',
                'subsection' => 'delete_tags',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('master.tags.name')
            ]));
        } else {
            $this->setError(Master::error());
        }
        
        return $this->done()->output;
    }
}
