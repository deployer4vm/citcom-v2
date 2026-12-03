<?php

namespace App\MainCms\Controllers;

use App\Http\Controllers\Document\DocumentFileController as ParentController;
use App\Facades\Document;
use App\MainCms\Models\DocumentLogs;
use App\MainCms\Models\Member\Member;
use App\Models\Document\DocumentFile;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class DocumentFileController extends ParentController
{
    public function list(Request $request, int $documentId): View
    {
        $this->buildParams(true, [
            'publish',
        ]);

        $data['document'] = Document::getDocumentModel(['id' => $documentId]);

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        $this->output['params']['orderBy'][] = [
            $data['document']['config']['file_order_by'],
            $data['document']['config']['file_order_type']
        ];

        $data['document_files'] = Document::listDocumentFile(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['document_files']->firstItem();
        $data['document_files']->withQueryString();

        $filter['year'] = now()->format('Y');
        $filter['month'] = now()->format('m');

        $data['latest'] = DocumentFile::where($filter)->first();

        if (Auth::user()->hasRole("member")) {
            return view('apps.documents.file.list', compact('data'), [
                'title' => __('document.file.name'),
                'breadcrumbs' => [
                    __('document.file.name') => ''
                ],
            ]);
        } else {
            return view('apps.documents.file.list', compact('data'), [
                'title' => __('document.file.name'),
                'routeBack' => route('document.list'),
                'breadcrumbs' => [
                    __('document.file.name') => ''
                ],
            ]);
        }

    }

    public function download($id)
    {
        $documentFile = Document::getDocumentFileModel([
            'id' => $id
        ]);

        $userId = Auth::user()->id;
        $memberId = Member::where('user_id', $userId)->first();

        //record log download
        DocumentLogs::create([
            'document_id' => $documentFile['document_id'],
            'document_file_id' => $documentFile['id'],
            'user_id' => Auth::user()->id,
            'member_id' => $memberId == null ? null : $memberId['id']
        ]);

        // record download
        Document::recordDownload(['id' => $id]);

        if ($documentFile['type'] == '0') {
            $file = config('cms.files.document.path') . $documentFile['document_id'] . '/' .
                $documentFile['file'];

            return response()->download(storage_path('app/public/document/' . $file));
        }

        if ($documentFile['type'] == '1') {

            return response()->download(storage_path('app/public/' . $documentFile['file']));
        }

        if ($documentFile['type'] == '2') {

            return redirect($documentFile['file']);
        }

    }

    public function listLog(Request $request): View
    {
        $filter = [];

        if (isset($request->documentId)) {
            $filter['document_id'] = $request->documentId;
        }

        $with = ['member', 'document', 'user'];

        $data['logs'] = DocumentLogs::with($with)->where('document_file_id', $request->id)->paginate(10);
        $data['no'] = $data['logs']->firstItem();
        $data['logs']->withQueryString();

        return view('apps.documents.file.log', compact('data'), [
            'title' => __('user.log.name'),
            'routeBack' => route('document.file.list', ['documentId' => 1]),
            'breadcrumbs' => [
                __('document.file.name') => '',
                __('user.log.name') => ''
            ],
        ]);
    }
}
