<?php

namespace App\Http\Controllers\Page;

use App\Base\BaseController;
use App\Facades\Page;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Page\PageMediaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PageMediaController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.page.active_childs.media')) {
            return abort(404);
        }
    }

    /**
     * List
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $pageId
     * 
     * @return \Illuminate\View\View
     */
    public function list(Request $request, int $pageId): View
    {
        $this->buildParams(true, [
            'publish'
        ]);

        $data['page'] = Page::getPageModel(['id' => $pageId]);
        if (!$data['page'] || $data['page'] && !$data['page']['config']['media']) {
            return abort(404);
        }

        $this->output['params']['filter'][] = ['page_id', $pageId];
        
        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }
        
        $this->output['params']['orderBy'][] = [
            $data['page']['config']['media_order_by'],
            $data['page']['config']['media_order_type']
        ];

        $data['medias'] = Page::listMedia(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['medias']->firstItem();
        $data['medias']->withQueryString();

        return view('apps.pages.media.list', compact('data'), [
            'title' => $data['page']->fieldLang()['title'].' - '.__('page.media.name'),
            'routeBack' => route('page.list'),
            'breadcrumbs' => [
                __('page.name') => route('page.list'),
                __('page.media.name') => ''
            ],
        ]);
    }

    /**
     * Create
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $pageId
     * 
     * @return \Illuminate\View\View
     */
    public function create(Request $request, int $pageId): View
    {
        $data['page'] = Page::getPageModel(['id' => $pageId]);
        if (!$data['page']) {
            return abort(404);
        }

        if (!Auth::user()->hasRole('webdev|super') && !$data['page']['config']['media_full_action']) {
            return abort(403);
        }

        $data['languages'] = $this->listLanguage();

        return view('apps.pages.media.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('page.media.name')
            ]),
            'routeBack' => route('page.media.list', ['pageId' => $pageId]),
            'breadcrumbs' => [
                __('page.name') => route('page.list'),
                __('page.media.name') => route('page.media.list', ['pageId' => $pageId]),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Page\PageMediaRequest $request
     * @param int $pageId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(PageMediaRequest $request, int $pageId): RedirectResponse
    {
        $page = Page::getPage($pageId);
        if (!Auth::user()->hasRole('webdev|super') && !$page['config']['media_full_action']) {
            return abort(403);
        }

        $input = $request->all();
        $input['page_id'] = $pageId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['is_youtube'] = (bool)$request->input('is_youtube');
        $input['publish'] = (bool)$request->input('publish');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = ['pageId' => $pageId];
        
        $data = Page::createMedia($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'page',
                'subsection' => 'create_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('page.media.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('page.media.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
    }

    /**
     * Edit
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $pageId
     * @param int $id
     * 
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $pageId, int $id): View
    {
        $data['page'] = Page::getPageModel(['id' => $pageId]);
        $data['media'] = Page::getMediaModel(['id' => $id]);
        if (!$data['page'] && !$data['media']) {
            return abort(404);
        }

        $data['languages'] = $this->listLanguage();

        return view('apps.pages.media.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('page.media.name')
            ]),
            'routeBack' => route('page.media.list', ['pageId' => $pageId]),
            'breadcrumbs' => [
                __('page.name') => route('page.list'),
                __('page.media.name') => route('page.media.list', ['pageId' => $pageId]),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Page\PageMediaRequest $request
     * @param int $pageId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(PageMediaRequest $request, int $pageId, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['page_id'] = $pageId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['is_youtube'] = (bool)$request->input('is_youtube');
        $input['publish'] = (bool)$request->input('publish');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = ['pageId' => $pageId];
        $oldData = Page::getMedia($id);
        
        $data = Page::updateMedia($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'page',
                'subsection' => 'update_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('page.media.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('page.media.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $pageId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Request $request, int $pageId, int $id): RedirectResponse
    {
        $page = Page::getPage($pageId);
        if (!Auth::user()->hasRole('webdev|super') && !$page['config']['media_full_action']) {
            return abort(403);
        }
        
        $media = Page::getMedia($id);

        $input['page_id'] = $pageId;
        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$media['publish'];
        $data = Page::updateMedia_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'page',
                'subsection' => ($data['publish'] ? 'publish_' : 'draft').'_media',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('page.media.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $pageId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function positionDrag(Request $request, int $pageId)
    {
        $i = 0;

        foreach ($request->data as $value) {
            $i++;
            Page::updateMedia_PositionDrag([['page_id', $pageId], ['id', $value]], $i);
        }
    }

    /**
     * Reset Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $pageId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPosition(Request $request, int $pageId): RedirectResponse
    {
        $data = Page::updateMedia_ResetPosition($pageId);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'page',
                'subsection' => 'reset_position_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-refresh',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('page.media.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
    }

    /**
     * Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $pageId
     * @param int $id
     * @param int position
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $pageId, int $id, int $position): RedirectResponse
    {
        $data = Page::updateMedia_Position([['page_id', $pageId], ['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'page',
                'subsection' => 'position_media_'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('page.media.name')
            ]));
        }

        return redirect()->back()->with('failed', Page::error());
    }

    /**
     * Force Delete
     * 
     * @param int $pageId
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $pageId, int $id)
    {
        $page = Page::getPage($pageId);
        if (!Auth::user()->hasRole('webdev|super') && !$page['config']['media_full_action']) {
            return abort(403);
        }
        
        $oldData = Page::getMedia($id);
        $delete = Page::forceDeleteMedia(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'page',
                'subsection' => 'delete_media',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('page.media.name')
            ]));
        } else {
            $this->setError(Page::error());
        }
        
        return $this->done()->output;
    }
}
