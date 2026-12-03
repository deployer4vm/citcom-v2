<?php

namespace App\Http\Controllers\Document;

use App\Base\BaseController;
use App\Facades\Master;
use App\Facades\Document;
use App\Facades\User\User;
use App\Facades\User\UserAcl;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\DocumentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DocumentController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.document.active')) {
            return abort(404);
        }
    }

    public function list(Request $request): View
    {
        $this->buildParams(true, [
            'publish',
        ]);

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        foreach (config('cmsConfig.module.document.ordering.default') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        $data['documents'] = Document::listDocument(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['documents']->firstItem();
        $data['documents']->withQueryString();

        return view('apps.documents.list', compact('data'), [
            'title' => __('document.name'),
            'breadcrumbs' => [
                __('document.name') => ''
            ],
        ]);
    }

    public function listAutoComplete(Request $request)
    {
        $this->buildParams();

        $this->output['params']['filter'][] = ['publish', 1];

        if ($request->input('detail') != null) {
            $this->output['params']['filter'][] = ['detail', 1];
        }

        $documents = Document::listDocument(
            $this->output['params']['filter'],
            5,
            false,
            $this->output['params']['orderBy']
        );
        $mapping = [];
        foreach ($documents as $key => $value) {
            $mapping[] = [
                'id' => $value['id'],
                'title' => $value->fieldLang()['name'],
            ];
        }

        $this->output['data'] = $mapping;

        return $this->done()->output;;
    }

    public function create(Request $request): View
    {
        $data['languages'] = $this->listLanguage();
        $data['templates'] = Master::listTemplate([['module', 'document']], 0, false);
        $data['roles'] = UserAcl::listRole([
            ['id', '!=', 1],
            ['id', '!=', 2],
            ['id', '!=', 3],
            ['id', '!=', 4],
            ['id', '!=', 5],
        ], 0, false);


        return view('apps.documents.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('document.name')
            ]),
            'routeBack' => route('document.list'),
            'breadcrumbs' => [
                __('document.name') => route('document.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    public function store(DocumentRequest $request): RedirectResponse
    {
        $input = $request->all();

        $data = Document::createDocument($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $data['created_by'],
                'section' => 'document',
                'subsection' => 'create',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('document.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('document.name')
            ]));
        }

        return redirect()->back()->with('failed', Document::error());
    }

    public function edit(Request $request, int $id): View
    {
        $data['document'] = Document::getDocumentModel(['id' => $id]);
        if (!$data['document']) {
            return abort(404);
        }

        $data['languages'] = $this->listLanguage();
        $data['templates'] = Master::listTemplate([['module', 'document']], 0, false);
        $data['roles'] = UserAcl::listRole([
            ['id', '!=', 1],
            ['id', '!=', 2],
            ['id', '!=', 3],
            ['id', '!=', 4],
            ['id', '!=', 5],
        ], 0, false);

        return view('apps.documents.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('document.name')
            ]),
            'routeBack' => route('document.list'),
            'breadcrumbs' => [
                __('document.name') => route('document.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    public function update(DocumentRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $oldData = Document::getDocument($id);

        $data = Document::updateDocument($input, $id);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'document',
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

            return $this->redirectForm('document.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('document.name')
            ]));
        }

        return redirect()->back()->with('failed', Document::error());
    }

    public function publish(Request $request, int $id): RedirectResponse
    {
        $document = Document::getDocumentModel(['id' => $id]);

        if ($document->menus()->count() > 0 || $document->widgets()->count() > 0) {
            return redirect()->back()->with('failed', __('alert.text.data_have_relation', [
                'attribute' => __('document.name')
            ]));
        }

        $data = Document::updateStatusDocument('publish', $id);
        if (!$data) {
            return redirect()->back()->with('failed', Document::error());
        }

        User::createUserLog([
            'ip_address' => $request->ip(),
            'user_id' => Auth::user()['id'],
            'section' => 'document',
            'subsection' => $data['publish'] ? 'publish' : 'draft',
            'attribute' => [
                'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                'color' => $data['publish'] ? 'main' : 'warning'
            ],
            'content' => $data,
        ]);

        return back()->with('success', __('alert.text.update_success', [
            'attribute' => __('document.name')
        ]));
    }

    public function approval(Request $request, int $id, int $approval): RedirectResponse
    {
        $data = Document::updateStatusDocument('approved', $id);
        if (!$data) {
            return redirect()->back()->with('failed', Document::error());
        }

        User::createUserLog([
            'ip_address' => $request->ip(),
            'user_id' => Auth::user()['id'],
            'section' => 'document',
            'subsection' => $data['approval'] == 1 ? 'approved' : ($data['approval'] == 2 ? 'need_approval' : 'rejected'),
            'attribute' => [
                'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
            ],
            'content' => $data,
        ]);

        return back()->with('success', __('alert.text.update_success', [
            'attribute' => __('document.name')
        ]));
    }

    public function resetPosition(Request $request): RedirectResponse
    {
        $data = Document::updateDocumentResetPosition();

        if (!$data) {
            return redirect()->back()->with('failed', Document::error());
        }

        User::createUserLog([
            'ip_address' => $request->ip(),
            'user_id' => Auth::user()['id'],
            'section' => 'document',
            'subsection' => 'reset_position',
            'attribute' => [
                'icon' => 'fi fi-rr-reload',
                'color' => 'secondary'
            ],
            'content' => null,
        ]);

        return back()->with('success', __('alert.text.update_success', [
            'attribute' => __('document.name')
        ]));
    }

    public function updatePosition(Request $request, int $id, string $position): RedirectResponse
    {
        $data = Document::updateDocumentPosition($id, $position);

        if (!$data) {
            return redirect()->back()->with('failed', Document::error());
        }

        User::createUserLog([
            'ip_address' => $request->ip(),
            'user_id' => Auth::user()['id'],
            'section' => 'document',
            'subsection' => 'position_' . $position,
            'attribute' => [
                'icon' => $position == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                'color' => 'secondary'
            ],
            'content' => $data,
        ]);

        return back()->with('success', __('alert.text.update_success', [
            'attribute' => __('document.name')
        ]));
    }

    public function forceDelete(int $id)
    {
        $oldData = Document::getDocument($id);
        $delete = Document::forceDeleteDocument(['id' => $id]);

        if ($delete) {
            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'document',
                'subsection' => 'delete',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('document.name')
            ]));
        } else {
            $this->setError(Document::error());
        }

        return $this->done()->output;
    }
}
