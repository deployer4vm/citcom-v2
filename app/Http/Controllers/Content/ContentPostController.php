<?php

namespace App\Http\Controllers\Content;

use App\Base\BaseController;
use App\Facades\Content;
use App\Facades\Master;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Content\ContentPostRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContentPostController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.content.active_childs.post')) {
            return abort(404);
        }
    }

    /**
     * List
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * 
     * @return \Illuminate\View\View
     */
    public function list(Request $request, int $sectionId): View
    {
        $this->buildParams(true, [
            'category_id',
            'publish'
        ]);

        $data['section'] = Content::getSectionModel(['id' => $sectionId]);
        if (!$data['section'] || $data['section'] && !$data['section']['config']['post']) {
            return abort(404);
        }

        if ($request->input('category_id') != null) {
            $this->output['params']['filter']['category_id'] = $request->input('category_id');
        }

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        $this->output['params']['filter'][] = ['section_id', $sectionId];
        $this->output['params']['orderBy'][] = [
            $data['section']['config']['post_order_by'],
            $data['section']['config']['post_order_type']
        ];

        $data['posts'] = Content::listPost(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['posts']->firstItem();
        $data['posts']->withQueryString();

        $data['categories'] = Content::listCategory([[['section_id', $sectionId], ['publish', 1]]], 0, false);

        $routeBack = route($request->attributes->getBoolean('managingElectionCandidates') ? 'feature.elections' : 'content.section.list');

        return view('apps.contents.post.list', compact('data'), [
            'title' => $data['section']->fieldLang()['name'].' - '.__('content.post.data.name'),
            'routeBack' => $routeBack,
            'breadcrumbs' => [
                __('content.name') => '',
                __('content.section.data.name') => $routeBack,
                __('content.post.data.name') => ''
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

        $post = Content::listPost(
            $this->output['params']['filter'],
            5,
            false,
            $this->output['params']['orderBy']
        );
        $mapping = [];
        foreach ($post as $key => $value) {
            $mapping[] = [
                'id' => $value['id'],
                'title' => $value->fieldLang()['title']
            ];
        }
        
        $this->output['data'] = $mapping;

        return $this->done()->output;;
    }

    /**
     * Create
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * 
     * @return \Illuminate\View\View
     */
    public function create(Request $request, int $sectionId): View
    {
        $data['section'] = Content::getSectionModel(['id' => $sectionId]);
        if (!$data['section'] || $data['section'] && !$data['section']['config']['post']) {
            return abort(404);
        }

        $data['languages'] = $this->listLanguage();
        $data['categories'] = Content::listCategory(
            [['section_id', $sectionId], ['publish', 1]],
            0,
            false
        );
        $data['templates'] = Master::listTemplate([
            ['module', 'content_post'],
            0,
            false
        ]);

        return view('apps.contents.post.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('content.post.name')
            ]),
            'routeBack' => route('content.section.post.list', ['sectionId' => $sectionId]),
            'breadcrumbs' => [
                __('content.name') => '',
                __('content.post.data.name') => route('content.section.post.list', ['sectionId' => $sectionId]),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Content\ContentPostRequest $request
     * @param int $sectionId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ContentPostRequest $request, int $sectionId): RedirectResponse
    {
        $input = $this->postInput($request);
        $input['section_id'] = $sectionId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['detail'] = (bool)$request->input('detail');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = ['sectionId' => $sectionId];
        
        $data = Content::createPost($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'content',
                'subsection' => 'create_post',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('content.section.post.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('content.post.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }
    
    /**
     * Edit
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $id
     * 
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $sectionId, int $id): View
    {
        $data['section'] = Content::getSectionModel(['id' => $sectionId]);
        $data['post'] = Content::getPostModel(['id' => $id, 'section_id' => $sectionId]);
        abort_unless($data['section'] && $data['post'], 404);

        $data['languages'] = $this->listLanguage();
        $data['categories'] = Content::listCategory(
            [['section_id', $sectionId], ['publish', 1]],
            0,
            false
        );
        $data['templates'] = Master::listTemplate([
            ['module', 'content_post'],
            0,
            false
        ]);

        if ($data['post']->tags()->count() > 0) {
            foreach ($data['post']->tags as $key => $value) {
                $tags[$key] = $value['tags']->fieldLang()['name'];
            }
    
            $data['tags'] = implode(',', $tags);
        }

        return view('apps.contents.post.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('content.post.name')
            ]),
            'routeBack' => route('content.section.post.list', ['sectionId' => $sectionId]),
            'breadcrumbs' => [
                __('content.name') => '',
                __('content.post.data.name') => route('content.section.post.list', ['sectionId' => $sectionId]),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\ContentPostRequest $request
     * @param int $sectionId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ContentPostRequest $request, int $sectionId, int $id): RedirectResponse
    {
        $where = [['id', $id], ['section_id', $sectionId]];
        $oldData = Content::getPost($where);
        abort_unless($oldData, 404);

        $input = $this->postInput($request);
        $input['section_id'] = $sectionId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['public'] = (bool)$request->input('public');
        $input['locked'] = (bool)$request->input('locked');
        $input['detail'] = (bool)$request->input('detail');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = ['sectionId' => $sectionId];
        
        $data = Content::updatePost($where, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => 'update_post',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('content.section.post.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    private function postInput(ContentPostRequest $request): array
    {
        if ($request->attributes->getBoolean('managingElectionCandidates')) {
            return $request->except([
                'id', 'approval', 'selected', 'position', 'hits', 'created_at', 'created_by',
                'updated_at', 'updated_by', 'deleted_at', 'deleted_by',
            ]);
        }

        return $request->all();
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Request $request, int $sectionId, int $id): RedirectResponse
    {
        $post = Content::getPostModel(['id' => $id]);

        if ($post->menu()->count() > 0) {
            return redirect()->back()->with('failed', __('alert.text.data_have_relation', [
                'attribute' => __('content.post.name')
            ]));
        }

        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$post['publish'];
        $data = Content::updatePost_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => ($data['publish'] ? 'publish' : 'draft').'_post',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Selected
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function selected(Request $request, int $sectionId, int $id): RedirectResponse
    {
        $post = Content::getPost($id);

        $input['updated_by'] = Auth::user()['id'];
        $input['selected'] = !$post['selected'];
        $data = Content::updatePost_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => ($data['selected'] ? 'selected' : 'unselected').'_post',
                'attribute' => [
                    'icon' => 'fi fi-rr-star',
                    'color' => $data['selected'] ? 'warning' : 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Approval
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $id
     * @param int $approval
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approval(Request $request, int $sectionId, int $id, int $approval): RedirectResponse
    {
        $input['updated_by'] = Auth::user()['id'];
        $input['approval'] = $approval;
        $data = Content::updatePost_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => ($data['approval'] == 1 ? 'approved' : ($data['approval'] == 2 ? 'need_approval' : 'rejected')).'_post',
                'attribute' => [
                    'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                    'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

     /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function positionDrag(Request $request, int $sectionId)
    {
        $i = 0;

        foreach ($request->data as $value) {
            $i++;
            Content::updatePost_PositionDrag([['section_id', $sectionId], ['id', $value]], $i);
        }
    }

    /**
     * Reset Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPosition(Request $request, int $sectionId): RedirectResponse
    {
        $data = Content::updatePost_ResetPosition($sectionId);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'reset_position_post',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }
    
    /**
     * Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $id
     * @param int position
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $sectionId, int $id, int $position): RedirectResponse
    {
        $data = Content::updatePost_Position([['section_id', $sectionId], ['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'position_post'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Force Delete
     * 
     * @param int $sectionId
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $sectionId, int $id)
    {
        $oldData = Content::getPost($id);
        $delete = Content::forceDeletePost(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'delete_post',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('content.post.name')
            ]));
        } else {
            $this->setError(Content::error());
        }
        
        return $this->done()->output;
    }
}
