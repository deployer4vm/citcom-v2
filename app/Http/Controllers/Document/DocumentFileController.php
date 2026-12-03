<?php

namespace App\Http\Controllers\Document;

use App\Base\BaseController;
use App\Facades\Document;
use App\Facades\Master;
use App\Facades\User\User;
use App\Facades\User\UserAcl;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DocumentFileController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.document.active')) {
            return abort(404);
        }
    }

    public function list(Request $request, int $documentId): View
    {
        $this->buildParams(true, [
            'publish',
        ]);

        $this->output['params']['filter'] = ['document_id', $documentId];

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        foreach (config('cmsConfig.module.document.ordering.file') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        $data['document_files'] = Document::listDocumentFile(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['document_files']->firstItem();
        $data['document_files']->withQueryString();

        $data['document'] = Document::getDocumentModel(['id' => $documentId]);

        return view('apps.documents.file.list', compact('data'), [
            'title' => __('document.file.name'),
            'breadcrumbs' => [
                __('document.file.name') => ''
            ],
        ]);
    }

    public function create(Request $request, int $documentId): View
    {
        $data['languages'] = $this->listLanguage();
        $data['document'] = Document::getDocumentModel(['id' => $documentId]);

        return view('apps.documents.file.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('document.file.name')
            ]),
            'routeBack' => route('document.file.list', ['documentId' => $documentId]),
            'breadcrumbs' => [
                __('document.file.name') => route('document.file.list', ['documentId' => $documentId]),
                __('global.button.add') => '',
            ],
        ]);
    }

    public function store(Request $request, int $documentId): RedirectResponse
    {
        $input = $request->all();

        $input['document_id'] = $documentId;
        $data = Document::createDocumentFile($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $data['created_by'],
                'section' => 'documentfile',
                'subsection' => 'create',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('document.file.list', [
                ...$input,
                'query' => [
                    'documentId' => $documentId,
                ],
            ])->with('success', __('alert.text.create_success', [
                'attribute' => __('document.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Document::error());
    }

    public function edit(Request $request, int $documentId, int $id): View
    {
        $data['document_file'] = Document::getDocumentFileModel(['id' => $id]);
        if (!$data['document_file']) {
            return abort(404);
        }

        $data['document'] = Document::getDocumentModel(['id' => $documentId]);

        $data['languages'] = $this->listLanguage();

        return view('apps.documents.file.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('document.file.name')
            ]),
            'routeBack' => route('document.file.list', ['documentId' => $documentId]),
            'breadcrumbs' => [
                __('document.file.name') => route('document.file.list', ['documentId' => $documentId]),
                __('global.button.edit') => '',
            ],
        ]);
    }

    public function update(Request $request, int $documentId, int $id): RedirectResponse
    {
        $input = $request->all();
        $oldData = Document::getDocumentFile($id);

        $data = Document::updateDocumentFile($input, $id);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'documentfile',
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

            return $this->redirectForm('document.file.list', [
                ...$input,
                'query' => [
                    'documentId' => $documentId,
                ],
            ])
                ->with('success', __('alert.text.update_success', [
                    'attribute' => __('document.file.name')
                ]));
        }

        return redirect()->back()->with('failed', Document::error());
    }

    public function publish(Request $request, int $documentId, int $id): RedirectResponse
    {
        $documentfile = Document::getDocumentFileModel(['id' => $id]);

        if (!$documentfile) {
            return redirect()->back()->with('failed', __('alert.text.not_found', [
                'attribute' => __('document.file.name')
            ]));
        }

        $data = Document::updateStatusDocumentFile('publish', $id);
        if (!$data) {
            return $this->redirectForm('document.file.list', [
                'query' => [
                    'documentId' => $documentId,
                ],
            ])->with('failed', Document::error());
        }

        User::createUserLog([
            'ip_address' => $request->ip(),
            'user_id' => Auth::user()['id'],
            'section' => 'documentfile',
            'subsection' => $data['publish'] ? 'publish' : 'draft',
            'attribute' => [
                'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                'color' => $data['publish'] ? 'main' : 'warning'
            ],
            'content' => $data,
        ]);

        return $this->redirectForm('document.file.list', [
            'query' => [
                'documentId' => $documentId,
            ],
        ])->with('success', __('alert.text.create_success', [
            'attribute' => __('document.file.name')
        ]));
    }

    public function approval(Request $request, int $documentId, int $id, int $approval): RedirectResponse
    {
        $data = Document::updateStatusDocumentFile('approved', $id);
        if (!$data) {
            return redirect()->back()->with('failed', Document::error());
        }

        User::createUserLog([
            'ip_address' => $request->ip(),
            'user_id' => Auth::user()['id'],
            'section' => 'documentfile',
            'subsection' => $data['approval'] == 1 ? 'approved' : ($data['approval'] == 2 ? 'need_approval' : 'rejected'),
            'attribute' => [
                'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
            ],
            'content' => $data,
        ]);

        return back()->with('success', __('alert.text.update_success', [
            'attribute' => __('document.file.name')
        ]));
    }

    public function selected(Request $request, int $documentId, int $id): RedirectResponse
    {
        $data = Document::updateStatusDocumentFile('selected', $id);
        if (!$data) {
            return redirect()->back()->with('failed', Document::error());
        }

        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => ($data['selected'] ? 'selected' : 'unselected') . '_file',
                'attribute' => [
                    'icon' => 'fi fi-rr-star',
                    'color' => $data['selected'] ? 'warning' : 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('document.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    public function download($id)
    {
        $documentFile = Document::getDocumentFile([
            'id' => $id,
            'with' => 'document',
        ]);
        $document = $documentFile['document'];

        if (!empty($document['roles'])) {

            $checkRole = Document::checkRoleDocumentFile(['id' => $document['id']], Auth::user()->hasRole()[0]['id']);

            if (Auth::guard()->check() == false && $checkRole > 0) {
                return redirect()->back()->with('warning', __('global.forbidden'));
            }
        }

        // record download
        Document::recordDownload(['id' => $id]);

        if ($documentFile['type'] == '0') {
            $file = config('cms.files.document.path') . $document['id'] . '/' .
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

    public function resetPosition(Request $request, int $documentId): RedirectResponse
    {
        $data = Document::updateDocumentFileResetPosition($documentId);

        if (!$data) {
            return redirect()->back()->with('failed', Document::error());
        }

        User::createUserLog([
            'ip_address' => $request->ip(),
            'user_id' => Auth::user()['id'],
            'section' => 'documentfile',
            'subsection' => 'reset_position',
            'attribute' => [
                'icon' => 'fi fi-rr-reload',
                'color' => 'secondary'
            ],
            'content' => null,
        ]);

        return back()->with('success', __('alert.text.update_success', [
            'attribute' => __('document.file.name')
        ]));
    }

    public function positionDrag(Request $request, int $documentId)
    {
        $i = 0;

        foreach ($request->data as $value) {
            $i++;
            Document::updateDocumentFilePositionDrag([['document_id', $documentId], ['id', $value]], $i);
        }
    }

    public function updatePosition(Request $request, int $documentId, int $id, string $position): RedirectResponse
    {
        $data = Document::updateDocumentFilePosition($id, $position);

        if (!$data) {
            return redirect()->back()->with('failed', Document::error());
        }

        User::createUserLog([
            'ip_address' => $request->ip(),
            'user_id' => Auth::user()['id'],
            'section' => 'documentfile',
            'subsection' => 'position_' . $position,
            'attribute' => [
                'icon' => $position == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                'color' => 'secondary'
            ],
            'content' => $data,
        ]);

        return back()->with('success', __('alert.text.update_success', [
            'attribute' => __('document.file.name')
        ]));
    }

    public function forceDelete(int $documentId, int $id)
    {
        $oldData = Document::getDocumentFile($id);
        $delete = Document::forceDeleteDocumentFile(['id' => $id]);

        if ($delete) {
            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'documentfile',
                'subsection' => 'delete',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('document.file.name')
            ]));
        } else {
            $this->setError(Document::error());
        }

        return $this->done()->output;
    }
}
