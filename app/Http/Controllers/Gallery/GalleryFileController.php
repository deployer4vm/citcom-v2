<?php

namespace App\Http\Controllers\Gallery;

use App\Base\BaseController;
use App\Facades\Gallery;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Gallery\GalleryFileMultipleRequest;
use App\Http\Requests\Gallery\GalleryFileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GalleryFileController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.gallery.active_childs.file')) {
            return abort(404);
        }
    }

    /**
     * List
     *
     * @param \Illuminate\Http\Request $request
     * @param int $albumId
     *
     * @return \Illuminate\View\View
     */
    public function list(Request $request, int $albumId): View
    {
        $this->buildParams(true, [
            'publish'
        ]);

        $data['album'] = Gallery::getAlbumModel(['id' => $albumId]);
        if (!$data['album']) {
            return abort(404);
        }

        $this->output['params']['filter'][] = ['album_id', $albumId];
        $this->output['params']['orderBy'][] = [
            $data['album']['config']['file_order_by'],
            $data['album']['config']['file_order_type']
        ];

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        if ($request->input('limit') == null) {
            $this->output['params']['query']['limit'] = 6;
        }

        $data['files'] = Gallery::listFile(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['files']->firstItem();
        $data['files']->withQueryString();

        $data['categories'] = Gallery::listCategory(
            [
                ['publish', 1],
                ['approval', 1]
            ],
            0,
            false
        );

        return view('apps.galleries.file.list', compact('data'), [
            'title' => __('gallery.file.name'),
            'routeBack' => route('gallery.album.list'),
            'breadcrumbs' => [
                __('gallery.name') => route('gallery.album.list'),
                __('gallery.file.data.name') => '',
            ],
        ]);
    }

    /**
     * Create
     *
     * @param \Illuminate\Http\Request $request
     * @param int $albumId
     *
     * @return \Illuminate\View\View
     */
    public function create(Request $request, int $albumId): View
    {
        $data['album'] = Gallery::getAlbumModel(['id' => $albumId]);
        if (!$data['album']) {
            return abort(404);
        }
        $data['categories'] = Gallery::listCategory(
            [
                ['publish', 1],
                ['approval', 1]
            ],
            0,
            false
        );

        $data['languages'] = $this->listLanguage();

        return view('apps.galleries.file.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('gallery.file.name')
            ]),
            'routeBack' => route('gallery.album.file.list', ['albumId' => $albumId]),
            'breadcrumbs' => [
                __('gallery.name') => route('gallery.album.list'),
                __('gallery.file.data.name') => route('gallery.album.file.list', ['albumId' => $albumId]),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     *
     * @param App\Http\Requests\Gallery\GalleryFileRequest $request
     * @param int $albumId
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(GalleryFileRequest $request, int $albumId): RedirectResponse
    {
        $album = Gallery::getAlbum($albumId);

        $input = $request->all();
        $input['category_id'] = $request->category_id ?? $album['category_id'];
        $input['album_id'] = $albumId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = ['albumId' => $albumId];

        $data = Gallery::createFile($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'gallery',
                'subsection' => 'create_file',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('gallery.album.file.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('gallery.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
    }

    /**
     * Store Multiple
     *
     * @param App\Http\Requests\Gallery\GalleryFileMultipleRequest $request
     * @param int $albumId
     *
     * @return \Illuminate\Http\Response
     */
    public function storeMultiple(GalleryFileMultipleRequest $request, int $albumId)
    {
        $album = Gallery::getAlbum($albumId);

        $input = $request->all();
        $input['category_id'] = $request->category_id ?? $album['category_id'];
        $input['album_id'] = $albumId;
        $input['type'] = 0;
        $input['image_type'] = 0;
        $input['video_type'] = 0;
        $input['file'] = $request->file('file');
        $input['publish'] = 1;
        $input['public'] = 1;
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];

        $data = Gallery::createFile_Multiple($input);

        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'gallery',
                'subsection' => 'create_file_dragdrop',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            $this->setMessage(__('alert.text.upload_success', [
                'attribute' => __('gallery.file.name')
            ]));

        } else {
            $this->setError(Gallery::error());
        }

        return $this->done()->output;
    }

    /**
     * Edit
     *
     * @param \Illuminate\Http\Request $request
     * @param int $albumId
     * @param int $id
     *
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $albumId, int $id): View
    {
        $data['album'] = Gallery::getAlbumModel(['id' => $albumId]);
        $data['file'] = Gallery::getFileModel(['id' => $id]);
        if (!$data['album'] && !$data['file']) {
            return abort(404);
        }
        $data['categories'] = Gallery::listCategory(
            [
                ['publish', 1],
                ['approval', 1]
            ],
            0,
            false
        );

        $data['languages'] = $this->listLanguage();

        return view('apps.galleries.file.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('gallery.file.name')
            ]),
            'routeBack' => route('gallery.album.file.list', ['albumId' => $albumId]),
            'breadcrumbs' => [
                __('gallery.name') => route('gallery.album.list'),
                __('gallery.file.data.name') => route('gallery.album.file.list', ['albumId' => $albumId]),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     *
     * @param App\Http\Requests\Gallery\GalleryFileRequest $request
     * @param int $albumId
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(GalleryFileRequest $request, int $albumId, int $id): RedirectResponse
    {
        $album = Gallery::getAlbum($albumId);

        $input = $request->all();
        $input['category_id'] = $request->category_id ?? $album['category_id'];
        $input['album_id'] = $albumId;
        $input['multiple_lang'] = (bool)$request->input('multiple_lang');
        $input['publish'] = (bool)$request->input('publish');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = ['albumId' => $albumId];
        $oldData = Gallery::getFile($id);

        $data = Gallery::updateFile($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'gallery',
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

            return $this->redirectForm('gallery.album.file.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
    }

    /**
     * Publish
     *
     * @param \Illuminate\Http\Request $request
     * @param int $albumId
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function publish(Request $request, int $albumId, int $id): RedirectResponse
    {
        $album = Gallery::getAlbum($albumId);
        if (!Auth::user()->hasRole('webdev|super') && !$album['config']['file_full_action']) {
            return abort(403);
        }

        $file = Gallery::getFile($id);

        $input['album_id'] = $albumId;
        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$file['publish'];
        $data = Gallery::updateFile_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'gallery',
                'subsection' => ($data['publish'] ? 'publish' : 'draft').'_file',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
    }

    /**
     * Publish
     *
     * @param \Illuminate\Http\Request $request
     * @param int $albumId
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function positionDrag(Request $request, int $albumId)
    {
        $i = 0;

        foreach ($request->data as $value) {
            $i++;
            Gallery::updateFile_PositionDrag([['album_id', $albumId], ['id', $value]], $i);
        }
    }

    /**
     * Reset Position
     *
     * @param \Illuminate\Http\Request $request
     * @param int $albumId
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPosition(Request $request, int $albumId): RedirectResponse
    {
        $data = Gallery::updateFile_ResetPosition($albumId);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'gallery',
                'subsection' => 'reset_position_file',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
    }

    /**
     * Position
     *
     * @param \Illuminate\Http\Request $request
     * @param int $albumId
     * @param int $id
     * @param int position
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function position(Request $request, int $albumId, int $id, int $position): RedirectResponse
    {
        $data = Gallery::updateFile_Position([['album_id', $albumId], ['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'gallery',
                'subsection' => 'position_file_'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.file.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
    }

    /**
     * Force Delete
     *
     * @param int $albumId
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $albumId, int $id)
    {
        $album = Gallery::getAlbum($albumId);
        if (!Auth::user()->hasRole('webdev|super') && !$album['config']['file_full_action']) {
            return abort(403);
        }

        $oldData = Gallery::getFile($id);
        $delete = Gallery::forceDeleteFile(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'gallery',
                'subsection' => 'delete_file',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('gallery.file.name')
            ]));
        } else {
            $this->setError(Gallery::error());
        }

        return $this->done()->output;
    }
}
