<?php

namespace App\Http\Controllers\Banner;

use App\Base\BaseController;
use App\Facades\Banner;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Banner\BannerFileRequest;
use App\Http\Requests\Banner\BannerFileMultipleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BannerFileController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.banner.active')) {
            return abort(404);
        }
    }

    /**
     * List
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $bannerId
     * 
     * @return \Illuminate\View\View
     */
    public function list(Request $request, int $bannerId): View
    {
        $this->buildParams(true, [
            'type',
            'publish'
        ]);

        $data['banner'] = Banner::getBannerModel(['id' => $bannerId]);
        if (!$data['banner']) {
            return abort(404);
        }

        $this->output['params']['filter'][] = ['banner_id', $bannerId];
        $this->output['params']['orderBy'][] = [
            $data['banner']['config']['file_order_by'],
            $data['banner']['config']['file_order_type']
        ];

        if ($request->input('type') != null) {
            $this->output['params']['filter'][] = ['type', $request->input('type')];
        }

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        if ($request->input('limit') == null) {
            $this->output['params']['query']['limit'] = 6;
        }

        $data['files'] = Banner::listFile(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['files']->firstItem();
        $data['files']->withQueryString();

        return view('apps.banners.file.list', compact('data'), [
            'title' => __('banner.file.name'),
            'breadcrumbs' => [
                __('banner.name') => route('banner.list'),
                __('banner.file.data.name') => '',
            ],
        ]);
    }

    /**
     * Create
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $bannerId
     * 
     * @return \Illuminate\View\View
     */
    public function create(Request $request, int $bannerId): View
    {
        $data['banner'] = Banner::getBannerModel(['id' => $bannerId]);
        if (!$data['banner']) {
            return abort(404);
        }

        if (!Auth::user()->hasRole('webdev|super') && !$data['banner']['config']['file_full_action']) {
            return abort(403);
        }

        $data['languages'] = $this->listLanguage();

        return view('apps.banners.file.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('banner.file.name')
            ]),
            'routeBack' => route('banner.file.list', ['bannerId' => $bannerId]),
            'breadcrumbs' => [
                __('banner.name') => route('banner.list'),
                __('banner.file.data.name') => route('banner.file.list', ['bannerId' => $bannerId]),
                __('global.button.add') => '',
            ],
        ]);
    }
    
    /**
     * Store
     * 
     * @param App\Http\Requests\Banner\BannerFileRequest $request
     * @param int $bannerId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(BannerFileRequest $request, int $bannerId): RedirectResponse
    {
        $banner = Banner::getBanner($bannerId);
        if (!Auth::user()->hasRole('webdev|super') && !$banner['config']['file_full_action']) {
            return abort(403);
        }

        $input = $request->all();
        $input['banner_id'] = $bannerId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = ['bannerId' => $bannerId];
        
        $data = Banner::createFile($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'banner',
                'subsection' => 'create_file',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('banner.file.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('banner.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Banner::error());
    }

    /**
     * Store Multiple
     * 
     * @param App\Http\Requests\Banner\BannerFileMultipleRequest $request
     * @param int $bannerId
     * 
     * @return \Illuminate\Http\Response
     */
    public function storeMultiple(BannerFileMultipleRequest $request, int $bannerId)
    {
        $banner = Banner::getBanner($bannerId);
        if (!Auth::user()->hasRole('webdev|super') && !$banner['config']['file_full_action']) {
            return abort(403);
        }

        $input = $request->all();
        $input['banner_id'] = $bannerId;
        $input['type'] = 0;
        $input['image_type'] = 0;
        $input['video_type'] = 0;
        $input['file'] = $request->file('file');
        $input['publish'] = 1;
        $input['public'] = 1;
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];

        $data = Banner::createFile_Multiple($input);
        
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'banner',
                'subsection' => 'create_file_dragdrop',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            $this->setMessage(__('alert.text.upload_success', [
                'attribute' => __('banner.file.name')
            ]));

        } else {
            $this->setError(Banner::error());
        }
        
        return $this->done()->output;
    }

    /**
     * Edit
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $bannerId
     * @param int $id
     * 
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $bannerId, int $id): View
    {
        $data['banner'] = Banner::getBannerModel(['id' => $bannerId]);
        $data['file'] = Banner::getFileModel(['id' => $id]);
        if (!$data['banner'] && !$data['file']) {
            return abort(404);
        }

        $data['languages'] = $this->listLanguage();

        return view('apps.banners.file.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('banner.file.name')
            ]),
            'routeBack' => route('banner.file.list', ['bannerId' => $bannerId]),
            'breadcrumbs' => [
                __('banner.name') => route('banner.list'),
                __('banner.file.data.name') => route('banner.file.list', ['bannerId' => $bannerId]),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Banner\BannerFileRequest $request
     * @param int $bannerId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(BannerFileRequest $request, int $bannerId, int $id): RedirectResponse
    {
        $input = $request->all();
        $input['banner_id'] = $bannerId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = ['bannerId' => $bannerId];
        $oldData = Banner::getFile($id);
        
        $data = Banner::updateFile($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'banner',
                'subsection' => 'update_file',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('banner.file.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('banner.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Banner::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $bannerId
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Request $request, int $bannerId, int $id): RedirectResponse
    {
        $banner = Banner::getBanner($bannerId);
        if (!Auth::user()->hasRole('webdev|super') && !$banner['config']['file_full_action']) {
            return abort(403);
        }

        $file = Banner::getFile($id);

        $input['banner_id'] = $bannerId;
        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$file['publish'];
        $data = Banner::updateFile_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'banner',
                'subsection' => $data['publish'] ? 'publish_file' : 'draft_file',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('banner.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Banner::error());
    }

    /**
     * Publish
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $bannerId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function positionDrag(Request $request, int $bannerId)
    {
        $i = 0;

        foreach ($request->data as $value) {
            $i++;
            Banner::updateFile_PositionDrag([['banner_id', $bannerId], ['id', $value]], $i);
        }
    }

    /**
     * Reset Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $bannerId
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPosition(Request $request, int $bannerId): RedirectResponse
    {
        $data = Banner::updateFile_ResetPosition($bannerId);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'banner',
                'subsection' => 'reset_position_file',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('banner.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Banner::error());
    }

    /**
     * Position
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $bannerId
     * @param int $id
     * @param int position
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $bannerId, int $id, int $position): RedirectResponse
    {
        $data = Banner::updateFile_Position([['banner_id', $bannerId], ['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'banner',
                'subsection' => 'position_file_'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('banner.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Banner::error());
    }

    /**
     * Force Delete
     * 
     * @param int $bannerId
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $bannerId, int $id)
    {
        $banner = Banner::getBanner($bannerId);
        if (!Auth::user()->hasRole('webdev|super') && !$banner['config']['file_full_action']) {
            return abort(403);
        }
        
        $oldData = Banner::getFile($id);
        $delete = Banner::forceDeleteFile(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'banner',
                'subsection' => 'delete_file',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('banner.file.name')
            ]));
        } else {
            $this->setError(Banner::error());
        }
        
        return $this->done()->output;
    }
}
