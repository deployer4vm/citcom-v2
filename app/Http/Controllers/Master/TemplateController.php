<?php

namespace App\Http\Controllers\Master;

use App\Base\BaseController;
use App\Facades\Master;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Master\TemplateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TemplateController extends BaseController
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

        if ($request->input('module') != null) {
            $this->output['params']['filter'][]['module'] = $request->input('module');
        }

        $data['templates'] = Master::listTemplate(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['templates']->firstItem();
        $data['templates']->withQueryString();

        $data['modules'] = Master::listTemplateModule();

        return view('apps.masters.template.list', compact('data'), [
            'title' => __('master.template.name'),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.template.name') => ''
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
        $data['modules'] = Master::listTemplateModule();

        return view('apps.masters.template.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('master.template.name')
            ]),
            'routeBack' => route('master.template.list', $request->query()),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.template.name') => route('master.template.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Master\TemplateRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(TemplateRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        
        $data = Master::createTemplate($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'template',
                'subsection' => 'create_template',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('master.template.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('master.template.name')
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
        $data['template'] = Master::getTemplate([
            ['id', $id]
        ]);
        if (!$data['template'])
            return abort(404);

        $data['modules'] = Master::listTemplateModule();

        return view('apps.masters.template.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('master.template.name')
            ]),
            'routeBack' => route('master.template.list', $request->query()),
            'breadcrumbs' => [
                __('master.name') => '',
                __('master.template.name') => route('master.template.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Master\TemplateRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(TemplateRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Master::getTemplate($id);
        
        $data = Master::updateTemplate($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'template',
                'subsection' => 'update_template',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('master.template.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('master.template.name')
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
        $oldData = Master::getTemplate($id);
        $delete = Master::forceDeleteTemplate(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'template',
                'subsection' => 'delete_template',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('master.template.name')
            ]));
        } else {
            $this->setError(Master::error());
        }
        
        return $this->done()->output;
    }
}
