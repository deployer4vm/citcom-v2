<?php

namespace App\Http\Controllers\Content;

use App\Base\BaseController;
use App\Facades\Content;
use App\Facades\Master;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Content\ContentSectionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContentSectionController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.content.active_childs.section')) {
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

        foreach (config('cmsConfig.module.content.ordering.default_section') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        $data['sections'] = Content::listSection(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['sections']->firstItem();
        $data['sections']->withQueryString();

        return view('apps.contents.section.list', compact('data'), [
            'title' => __('content.name').' - '.__('content.section.data.name'),
            'breadcrumbs' => [
                __('content.name') => '',
                __('content.section.data.name') => ''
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

        $section = Content::listSection(
            $this->output['params']['filter'],
            5,
            false,
            $this->output['params']['orderBy']
        );
        $mapping = [];
        foreach ($section as $key => $value) {
            $mapping[] = [
                'id' => $value['id'],
                'title' => $value->fieldLang()['name']
            ];
        }
        
        $this->output['data'] = $mapping;

        return $this->done()->output;;
    }

    /**
     * get template list
     */
    private function getTemplateList()
    {
        $templates = Master::listTemplate(
            [
                ['module', ['content_section', 'content_category', 'content_post']]
            ], 
            0, 
            false
        );
        $setListTemplates = [
            'section' => [],
            'category' => [],
            'post' => []
        ];
        foreach ($templates as $key => $value) {
            if ($value['module'] == 'content_section' && $value['type'] == 'list') {
                $setListTemplates['section'][] = $value;
            }
            if ($value['module'] == 'content_category') {
                $setListTemplates['category'][] = $value;
            }
            if ($value['module'] == 'content_section' && $value['type'] == 'detail') {
                $setListTemplates['post'][] = $value;
            }
        }

        return $setListTemplates;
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
        $data['templates'] = $this->getTemplateList();

        return view('apps.contents.section.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('content.section.name')
            ]),
            'routeBack' => route('content.section.list', $request->query()),
            'breadcrumbs' => [
                __('content.name') => '',
                __('content.section.data.name') => route('content.section.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Content\ContentSectionRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ContentSectionRequest $request): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['detail'] = (bool)$request->input('detail');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        
        $data = Content::createSection($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'content',
                'subsection' => 'create_section',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('content.section.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('content.section.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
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
        $data['section'] = Content::getSectionModel(['id' => $id]);
        if (!$data['section'])
            return abort(404);

        $data['languages'] = $this->listLanguage();
        $data['templates'] = $this->getTemplateList();

        return view('apps.contents.section.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('content.section.name')
            ]),
            'routeBack' => route('content.section.list', $request->query()),
            'breadcrumbs' => [
                __('content.name') => '',
                __('content.section.data.name') => route('content.section.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Content\ContentSectionRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ContentSectionRequest $request, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['detail'] = (bool)$request->input('detail');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = Content::getSection($id);
        
        $data = Content::updateSection($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => 'update_section',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('content.section.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('content.section.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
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
        $section = Content::getSectionModel(['id' => $id]);

        if ($section->menu()->count() > 0 || $section->widgets()->count() > 0) {
            return redirect()->back()->with('failed', __('alert.text.data_have_relation', [
                'attribute' => __('content.section.name')
            ]));
        }

        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$section['publish'];
        $data = Content::updateSection_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => ($data['publish'] ? 'publish' : 'draft').'_section',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.section.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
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
        $data = Content::updateSection_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => ($data['approval'] == 1 ? 'approved' : ($data['approval'] == 2 ? 'need_approval' : 'rejected')).'_section',
                'attribute' => [
                    'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                    'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.section.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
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
            Content::updateSection_PositionDrag([['id', $value]], $i);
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
        $data = Content::updateSection_ResetPosition();
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'reset_position_section',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.section.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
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
        $data = Content::updateSection_Position([['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'position_section_'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.section.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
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
        $oldData = Content::getSection($id);
        $delete = Content::forceDeleteSection([['id', $id]]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'delete_section',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('content.section.name')
            ]));
        } else {
            $this->setError(Content::error());
        }
        
        return $this->done()->output;
    }
}
