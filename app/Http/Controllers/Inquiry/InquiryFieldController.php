<?php

namespace App\Http\Controllers\Inquiry;

use App\Base\BaseController;
use App\Facades\Inquiry;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inquiry\InquiryFieldRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InquiryFieldController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.inquiry.active_childs.field')) {
            return abort(404);
        }
    }

    /**
     * List
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     * 
     * @return \Illuminate\View\View
     */
    public function list(Request $request, $inquiryId): View
    {
        $this->buildParams();

        $data['inquiry'] = Inquiry::getInquiryModel(['id' => $inquiryId]);
        if (!$data['inquiry'] || $data['inquiry'] && !$data['inquiry']['config']['show_form']) {
            return abort(404);
        }

        $this->output['params']['filter'][] = ['inquiry_id', $inquiryId];

        foreach (config('cmsConfig.module.inquiry.ordering.default_field') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        $data['fields'] = Inquiry::listField(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['fields']->firstItem();
        $data['fields']->withQueryString();

        return view('apps.inquiries.field.list', compact('data'), [
            'title' => $data['inquiry']->fieldLang()['name'].' - '.__('inquiry.field.name'),
            'routeBack' => route('inquiry.list'),
            'breadcrumbs' => [
                __('inquiry.name') => route('inquiry.list'),
                __('inquiry.field.name') => ''
            ],
        ]);
    }

    /**
     * Create
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     * @param string $type
     * 
     * @return \Illuminate\View\View
     */
    public function create(Request $request, int $inquiryId, string $type): View
    {
        $data['type'] = $type;
        $data['inquiry'] = Inquiry::getInquiryModel(['id' => $inquiryId]);
        if (!$data['inquiry']) {
            return abort(404);
        }

        $data['field_type'] = config('cmsConfig.module.inquiry.field_type.'.$data['type']);
        $data['languages'] = $this->listLanguage();

        return view('apps.inquiries.field.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('inquiry.field.name')
            ]),
            'routeBack' => route('inquiry.field.list', ['inquiryId' => $inquiryId]),
            'breadcrumbs' => [
                __('inquiry.name') => route('inquiry.list'),
                __('inquiry.field.data.name') => route('inquiry.field.list', ['inquiryId' => $inquiryId]),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Inquiry\InquiryFieldRequest $request
     * @param int $inquiryId
     * @param string $type
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(InquiryFieldRequest $request, int $inquiryId, string $type): RedirectResponse
    {
        $input = $request->all();
        $input['inquiry_id'] = $inquiryId;
        $input['type'] = $type;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['is_unique'] = (bool)$request->input('is_unique');
        $input['publish'] = (bool)$request->input('publish');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = ['inquiryId' => $inquiryId];
        
        $data = Inquiry::createField($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'inquiry',
                'subsection' => 'create_field',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('inquiry.field.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('inquiry.field.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
    }

    /**
     * Edit
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     * @param string $type
     * @param int $id
     * 
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $inquiryId, string $type, int $id): View
    {
        $data['type'] = $type;
        $data['inquiry'] = Inquiry::getInquiryModel(['id' => $inquiryId]);
        $data['field'] = Inquiry::getFieldModel(['id' => $id]);
        if (!$data['inquiry'] && !$data['field']) {
            return abort(404);
        }

        $data['field_type'] = config('cmsConfig.module.inquiry.field_type.'.$data['type']);
        $data['languages'] = $this->listLanguage();

        return view('apps.inquiries.field.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('inquiry.field.name')
            ]),
            'routeBack' => route('inquiry.field.list', ['inquiryId' => $inquiryId]),
            'breadcrumbs' => [
                __('inquiry.name') => route('inquiry.list'),
                __('inquiry.field.data.name') => route('inquiry.field.list', ['inquiryId' => $inquiryId]),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Inquiry\InquiryFieldRequest $request
     * @param int $inquiryId
     * @param string $type
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(InquiryFieldRequest $request, int $inquiryId, string $type, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['inquiry_id'] = $inquiryId;
        $input['type'] = $type;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['is_unique'] = (bool)$request->input('is_unique');
        $input['publish'] = (bool)$request->input('publish');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = ['inquiryId' => $inquiryId];
        $oldData = Inquiry::getField($id);
        
        $data = Inquiry::updateField($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'inquiry',
                'subsection' => 'update_field',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('inquiry.field.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('inquiry.field.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Request $request, int $inquiryId, int $id): RedirectResponse
    {
        $field = Inquiry::getField($id);

        $input['inquiry_id'] = $inquiryId;
        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$field['publish'];
        $data = Inquiry::updateField_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'inquiry',
                'subsection' => ($data['publish'] ? 'publish' : 'draft').'_field',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('inquiry.field.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function positionDrag(Request $request, int $inquiryId)
    {
        $i = 0;

        foreach ($request->data as $value) {
            $i++;
            Inquiry::updateField_PositionDrag([['inquiry_id', $inquiryId], ['id', $value]], $i);
        }
    }

    /**
     * Reset Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPosition(Request $request, int $inquiryId): RedirectResponse
    {
        $data = Inquiry::updateField_ResetPosition($inquiryId);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'inquiry',
                'subsection' => 'reset_position_field',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('inquiry.field.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
    }

    /**
     * Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     * @param int $id
     * @param int position
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $inquiryId, int $id, int $position): RedirectResponse
    {
        $data = Inquiry::updateField_Position([['inquiry_id', $inquiryId], ['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'inquiry',
                'subsection' => 'position_field_'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('inquiry.field.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
    }

    /**
     * Force Delete
     * 
     * @param int $inquiryId
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $inquiryId, int $id)
    {
        $oldData = Inquiry::getField($id);
        $delete = Inquiry::forceDeleteField(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'inquiry',
                'subsection' => 'delete_field',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('inquiry.field.name')
            ]));
        } else {
            $this->setError(Inquiry::error());
        }
        
        return $this->done()->output;
    }
}
