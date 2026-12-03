<?php

namespace App\Http\Controllers\Content;

use App\Base\BaseController;
use App\Facades\Content;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Content\ContentPostMediaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContentPostMediaController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.content.active_childs.post_media')) {
            return abort(404);
        }
    }

    /**
     * List
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $postId
     * 
     * @return \Illuminate\View\View
     */
    public function list(Request $request, int $sectionId, int $postId): View
    {
        $this->buildParams(true, [
            'publish'
        ]);

        $data['post'] = Content::getPostModel(['id' => $postId]);
        if (!$data['post'] || $data['post'] && !$data['post']['config']['media']) {
            return abort(404);
        }

        $this->output['params']['filter'][] = ['post_id', $postId];

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }
        
        $this->output['params']['orderBy'][] = [
            $data['post']['config']['media_order_by'],
            $data['post']['config']['media_order_type']
        ];

        $data['medias'] = Content::listPostMedia(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['medias']->firstItem();
        $data['medias']->withQueryString();

        return view('apps.contents.post.media.list', compact('data'), [
            'title' => $data['post']->fieldLang()['title'].' - '.__('content.post_media.name'),
            'routeBack' => route('content.section.post.list', ['sectionId' => $sectionId]),
            'breadcrumbs' => [
                __('content.post.data.name') => route('content.section.post.list', ['sectionId' => $sectionId]),
                __('content.post_media.name') => ''
            ],
        ]);
    }

    /**
     * Create
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $postId
     * 
     * @return \Illuminate\View\View
     */
    public function create(Request $request, int $sectionId, int $postId): View
    {
        $data['post'] = Content::getPostModel(['id' => $postId]);
        if (!$data['post']) {
            return abort(404);
        }

        if (!Auth::user()->hasRole('webdev|super') && !$data['post']['config']['media_full_action']) {
            return abort(403);
        }

        $data['languages'] = $this->listLanguage();

        return view('apps.contents.post.media.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('content.post_media.name')
            ]),
            'routeBack' => route('content.section.post.media.list', ['sectionId' => $sectionId, 'postId' => $postId]),
            'breadcrumbs' => [
                __('content.post.data.name') => route('content.section.post.list', ['sectionId' => $sectionId]),
                __('content.post_media.name') => route('content.section.post.media.list', ['sectionId' => $sectionId, 'postId' => $postId]),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Content\ContentPostMediaRequest $request
     * @param int $sectionId
     * @param int $postId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ContentPostMediaRequest $request, int $sectionId, int $postId): RedirectResponse
    {
        $post = Content::getPost($postId);
        if (!Auth::user()->hasRole('webdev|super') && !$post['config']['media_full_action']) {
            return abort(403);
        }

        $input = $request->all();
        $input['post_id'] = $postId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['is_youtube'] = (bool)$request->input('is_youtube');
        $input['publish'] = (bool)$request->input('publish');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = ['sectionId' => $sectionId, 'postId' => $postId];
        
        $data = Content::createPostMedia($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'content',
                'subsection' => 'create_post_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('content.section.post.media.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('content.post_media.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Edit
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $postId
     * @param int $id
     * 
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $sectionId, int $postId, int $id): View
    {
        $data['post'] = Content::getPostModel(['id' => $postId]);
        $data['media'] = Content::getPostMediaModel(['id' => $id]);
        if (!$data['post'] && !$data['media']) {
            return abort(404);
        }

        $data['languages'] = $this->listLanguage();

        return view('apps.contents.post.media.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('content.post_media.name')
            ]),
            'routeBack' => route('content.section.post.media.list', ['sectionId' => $sectionId, 'postId' => $postId]),
            'breadcrumbs' => [
                __('content.post.data.name') => route('content.section.post.list', ['sectionId' => $sectionId]),
                __('content.post_media.name') => route('content.section.post.media.list', ['sectionId' => $sectionId, 'postId' => $postId]),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Content\ContentPostMediaRequest $request
     * @param int $sectionId
     * @param int $postId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ContentPostMediaRequest $request, int $sectionId, int $postId, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['post_id'] = $postId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['is_youtube'] = (bool)$request->input('is_youtube');
        $input['publish'] = (bool)$request->input('publish');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = ['sectionId' => $sectionId, 'postId' => $postId];
        $oldData = Content::getPostMedia($id);
        
        $data = Content::updatePostMedia($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => 'update_post_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('content.section.post.media.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post_media.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $postId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Request $request, int $sectionId, int $postId, int $id): RedirectResponse
    {
        $post = Content::getPost($postId);
        if (!Auth::user()->hasRole('webdev|super') && !$post['config']['media_full_action']) {
            return abort(403);
        }
        
        $media = Content::getPostMedia($id);

        $input['post_id'] = $postId;
        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$media['publish'];
        $data = Content::updatePostMedia_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => ($data['publish'] ? 'publish' : 'draft').'_post_media',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post_media.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $postId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function positionDrag(Request $request, int $sectionId, int $postId)
    {
        $i = 0;

        foreach ($request->data as $value) {
            $i++;
            Content::updatePostMedia_PositionDrag([['post_id', $postId], ['id', $value]], $i);
        }
    }

    /**
     * Reset Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $postId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPosition(Request $request, int $sectionId, int $postId): RedirectResponse
    {
        $data = Content::updatePostMedia_ResetPosition($postId);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'reset_position_post_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-refresh',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post_media.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $postId
     * @param int $id
     * @param int position
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $sectionId, int $postId, int $id, int $position): RedirectResponse
    {
        $data = Content::updatePostMedia_Position([['post_id', $postId], ['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'position_post_media_'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post_media.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Force Delete
     * 
     * @param int $sectionId
     * @param int $postId
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $sectionId, int $postId, int $id)
    {
        $post = Content::getPost($postId);
        if (!Auth::user()->hasRole('webdev|super') && !$post['config']['media_full_action']) {
            return abort(403);
        }
        
        $oldData = Content::getPostMedia($id);
        $delete = Content::forceDeletePostMedia(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'content',
                'subsection' => 'delete_post_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('content.post_media.name')
            ]));
        } else {
            $this->setError(Content::error());
        }
        
        return $this->done()->output;
    }
}
