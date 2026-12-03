<?php

namespace App\Http\Controllers\Inquiry;

use App\Base\BaseController;
use App\Exports\Inquiry\FormExport;
use App\Facades\Inquiry;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InquiryFormController extends BaseController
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
     * @return \Illuminate\View\View|mixed
     */
    public function list(Request $request, int $inquiryId)
    {
        $this->buildParams(true, [
            'status'
        ]);

        $data['inquiry'] = Inquiry::getInquiryModel(['id' => $inquiryId]);
        if (!$data['inquiry'] || $data['inquiry'] && !$data['inquiry']['config']['show_form']) {
            return abort(404);
        }

        $this->output['params']['filter'][] = ['inquiry_id', $inquiryId];

        if ($request->input('status') != null) {
            $this->output['params']['filter']['status'] = $request->input('status');
        }

        $data['forms'] = Inquiry::listForm(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            [
                ['submit_time', 'DESC']
            ]
        );
        $data['no'] = $data['forms']->firstItem();
        $data['forms']->withQueryString();

        $orderField = [];
        foreach (config('cmsConfig.module.inquiry.ordering.default_field') as $key => $value) {
            $orderField[] = [$key, $value];
        }
        $data['fields'] = Inquiry::listField(
            [
                ['inquiry_id', $inquiryId], 
                ['publish', 1]
            ],
            0,
            false,
            $orderField
        );

        return view('apps.inquiries.form.list', compact('data'), [
            'title' => $data['inquiry']->fieldLang()['name'].' - '.__('inquiry.inquiry_form.name'),
            'routeBack' => route('inquiry.list'),
            'breadcrumbs' => [
                __('inquiry.name') => route('inquiry.list'),
                __('inquiry.inquiry_form.name') => ''
            ],
        ]);
    }

    /**
     * Export
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     */
    public function export(Request $request, int $inquiryId)
    {
        $this->buildParams(true, [
            '_token',
            'status'
        ]);

        $inquiry = Inquiry::getInquiryModel($inquiryId);

        $orderField = [];
        foreach (config('cmsConfig.module.inquiry.ordering.default_field') as $key => $value) {
            $orderField[] = [$key, $value];
        }
        $fields = Inquiry::listField([
            ['inquiry_id', $inquiryId],
            ['publish', 1]
        ], 0 , false, $orderField);

        $this->output['params']['filter'][] = ['inquiry_id', $inquiryId];

        if ($request->input('status') != null) {
            $this->output['params']['filter']['status'] = $request->input('status');
        }

        $data = Inquiry::listForm($this->output['params']['filter'], 0, false, [['submit_time', 'DESC']]);
        if ($data->count() == 0) {
            return back()->with('warning', __('global.data.empty', [
                'attribute' => __('inquiry.inquiry_form.name')
            ]));
        }
        
        $fileName = $inquiry['slug'].'.xlsx';
        $export = new FormExport($inquiry, $fields, $data);
        $filePath = $export->store($fileName);

        return response()->download(storage_path('app/'.$filePath));
    }

    /**
     * Read
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     * @param int $id
     */
    public function read(Request $request, int $inquiryId, int $id)
    {
        $input['read_at'] = now()->format('Y-m-d H:i:s');
        $input['read_by'] = Auth::user()['id'];
        $read = Inquiry::updateForm($id, $input);

        if ($read) {
            $this->setMessage(__('alert.text.update_success', [
                'attribute' => __('inquiry.inquiry_form.data.name')
            ]));
        } else {
            $this->setError(Inquiry::error());
        }
        
        return $this->done()->output;
    }

    /**
     * Reset
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     */
    public function reset(Request $request, int $inquiryId)
    {
        $reset = Inquiry::resetForm($inquiryId);
        if (!$reset) {
            $this->setError(Inquiry::error());
        }

        $this->setMessage( __('alert.text.reset_success', [
            'attribute' => __('inquiry.inquiry_form.data.name')
        ]));
        
        return $this->done()->output;
    }

    /**
     * Delete
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $inquiryId
     * @param int $id
     */
    public function delete(Request $request, int $inquiryId, int $id)
    {
        $oldData = Inquiry::getForm($id);
        $delete = Inquiry::deleteForm($id);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'inquiry',
                'subsection' => 'delete_form',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('inquiry.inquiry_form.data.name')
            ]));
        } else {
            $this->setError(Inquiry::error());
        }
        
        return $this->done()->output;
    }
}
