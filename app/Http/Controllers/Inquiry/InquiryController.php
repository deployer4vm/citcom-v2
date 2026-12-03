<?php

namespace App\Http\Controllers\Inquiry;

use App\Base\BaseController;
use App\Facades\Inquiry;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inquiry\InquiryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InquiryController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.inquiry.active')) {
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

        foreach (config('cmsConfig.module.inquiry.ordering.default') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        $data['inquiries'] = Inquiry::listInquiry(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['inquiries']->firstItem();
        $data['inquiries']->withQueryString();

        return view('apps.inquiries.list', compact('data'), [
            'title' => __('inquiry.name'),
            'breadcrumbs' => [
                __('inquiry.name') => ''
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

        $inquiry = Inquiry::listInquiry(
            $this->output['params']['filter'],
            5,
            false,
            $this->output['params']['orderBy']
        );
        $mapping = [];
        foreach ($inquiry as $key => $value) {
            $mapping[] = [
                'id' => $value['id'],
                'title' => $value->fieldLang()['name']
            ];
        }
        
        $this->output['data'] = $mapping;

        return $this->done()->output;;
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

        return view('apps.inquiries.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('inquiry.name')
            ]),
            'routeBack' => route('inquiry.list', $request->query()),
            'breadcrumbs' => [
                __('inquiry.name') => route('inquiry.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Inquiry\InquiryRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(InquiryRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['detail'] = (bool)$request->input('detail');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        
        $data = Inquiry::createInquiry($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'inquiry',
                'subsection' => 'create',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('inquiry.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('inquiry.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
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
        $data['inquiry'] = Inquiry::getInquiryModel(['id' => $id]);
        if (empty($data['inquiry']))
            return abort(404);

        $data['languages'] = $this->listLanguage();

        return view('apps.inquiries.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('inquiry.name')
            ]),
            'routeBack' => route('inquiry.list', $request->query()),
            'breadcrumbs' => [
                __('inquiry.name') => route('inquiry.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\InquiryRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(InquiryRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['detail'] = (bool)$request->input('detail');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Inquiry::getInquiry($id);
        
        $data = Inquiry::updateInquiry($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'inquiry',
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

            return $this->redirectForm('inquiry.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('inquiry.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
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
        $inquiry = Inquiry::getInquiryModel(['id' => $id]);

        if ($inquiry->menu()->count() > 0 || $inquiry->widgets()->count() > 0) {
            return redirect()->back()->with('failed', __('alert.text.data_have_relation', [
                'attribute' => __('inquiry.name')
            ]));
        }

        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$inquiry['publish'];
        $data = Inquiry::updateInquiry_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'inquiry',
                'subsection' => $data['publish'] ? 'publish' : 'draft',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('inquiry.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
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
        $data = Inquiry::updateInquiry_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'inquiry',
                'subsection' => ($data['approval'] == 1 ? 'approved' : ($data['approval'] == 2 ? 'need_approval' : 'rejected')),
                'attribute' => [
                    'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                    'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('inquiry.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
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
            Inquiry::updateInquiry_PositionDrag([['id', $value]], $i);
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
        $data = Inquiry::updateInquiry_ResetPosition();
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'inquiry',
                'subsection' => 'reset_position',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('inquiry.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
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
        $data = Inquiry::updateInquiry_Position([['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'inquiry',
                'subsection' => 'position_'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('inquiry.name')
            ]));
        }

        return redirect()->back()->with('failed', Inquiry::error());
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
        $oldData = Inquiry::getInquiry($id);
        $delete = Inquiry::forceDeleteInquiry(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'inquiry',
                'subsection' => 'delete',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('inquiry.name')
            ]));
        } else {
            $this->setError(Inquiry::error());
        }
        
        return $this->done()->output;
    }
}
