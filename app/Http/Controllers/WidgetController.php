<?php

namespace App\Http\Controllers;

use App\Base\BaseController;
use App\Facades\User\User;
use App\Facades\Widget;
use App\Http\Requests\WidgetRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WidgetController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.widget.active')) {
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

        foreach (config('cmsConfig.module.widget.ordering.default') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        $data['widgets'] = Widget::listWidget(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['widgets']->firstItem();
        $data['widgets']->withQueryString();

        return view('apps.widgets.list', compact('data'), [
            'title' => __('widget.name'),
            'breadcrumbs' => [
                __('widget.name') => ''
            ],
        ]);
    }

    /**
     * Create
     * 
     * @param \Illuminate\Http\Request $request
     * @param string $type
     * 
     * @return \Illuminate\View\View
     */
    public function create(Request $request, string $type): View
    {
        $data['type'] = $type;
        $data['languages'] = $this->listLanguage();

        return view('apps.widgets.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('widget.name')
            ]),
            'routeBack' => route('widget.list', $request->query()),
            'breadcrumbs' => [
                __('widget.name') => route('widget.list'),
                __('global.button.add') => '',
                ucwords($type) => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\WidgetRequest $request
     * @param string $type
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(WidgetRequest $request, string $type): RedirectResponse
    {
        $input = $request->all();
        $input['type'] = $type;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['is_global'] = (bool)$request->input('is_global');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        
        $data = Widget::createWidget($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'widget',
                'subsection' => 'create',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('widget.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('widget.name')
            ]));
        }

        return redirect()->back()->with('failed', Widget::error());
    }
    
    /**
     * Edit
     * 
     * @param \Illuminate\Http\Request $request
     * @param string $type
     * @param int $id
     * 
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, string $type, int $id): View
    {
        $data['type'] = $type;
        $data['widget'] = Widget::getWidgetModel(['id' => $id]);
        if (empty($data['widget']))
            return abort(404);

        $data['languages'] = $this->listLanguage();

        return view('apps.widgets.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('widget.name')
            ]),
            'routeBack' => route('widget.list', $request->query()),
            'breadcrumbs' => [
                __('widget.name') => route('widget.list'),
                __('global.button.edit') => '',
                ucwords($type) => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\WidgetRequest $request
     * @param string $type
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(WidgetRequest $request, string $type, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['type'] = $type;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['is_global'] = (bool)$request->input('is_global');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Widget::getWidget($id);
        
        $data = Widget::updateWidget($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'widget',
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

            return $this->redirectForm('widget.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('widget.name')
            ]));
        }

        return redirect()->back()->with('failed', Widget::error());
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
        $widget = Widget::getWidget($id);

        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$widget['publish'];
        $data = Widget::updateWidget_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'widget',
                'subsection' => $data['publish'] ? 'publish' : 'draft',
                'attribute' => [
                    'icon' => $data['publish'] ? 'la la-check-circle' : 'la la-times-circle',
                    'color' => $data['publish'] ? 'primary' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('widget.name')
            ]));
        }

        return redirect()->back()->with('failed', Widget::error());
    }

    /**
     * Approval
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @param bool $approval
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approval(Request $request, int $id, bool $approval): RedirectResponse
    {
        $input['updated_by'] = Auth::user()['id'];
        $input['approval'] = $approval;
        $data = Widget::updateWidget_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'widget',
                'subsection' => $data['approval'] ? 'approved' : 'rejected',
                'attribute' => [
                    'icon' => $data['approval'] ? 'la la-check-circle' : 'la la-times-circle',
                    'color' => $data['approval'] ? 'success' : 'danger'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('widget.name')
            ]));
        }

        return redirect()->back()->with('failed', Widget::error());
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
            Widget::updateWidget_PositionDrag([['id', $value]], $i);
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
        $data = Widget::updateWidget_ResetPosition();
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'widget',
                'subsection' => 'reset_position',
                'attribute' => [
                    'icon' => 'la la-refresh',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('widget.name')
            ]));
        }

        return redirect()->back()->with('failed', Widget::error());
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
        $data = Widget::updateWidget_Position([['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'widget',
                'subsection' => 'position',
                'attribute' => [
                    'icon' => 'la la-sort',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('widget.name')
            ]));
        }

        return redirect()->back()->with('failed', Widget::error());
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
        $oldData = Widget::getWidget($id);
        $delete = Widget::forceDeleteWidget(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'widget',
                'subsection' => 'delete',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('widget.name')
            ]));
        } else {
            $this->setError(Widget::error());
        }
        
        return $this->done()->output;
    }
}
