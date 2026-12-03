<?php

namespace App\Http\Controllers\Gallery;

use App\Base\BaseController;
use App\Facades\Gallery;
use App\Facades\Master;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Gallery\GalleryAlbumRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GalleryAlbumController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.gallery.active_childs.album')) {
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

        foreach (config('cmsConfig.module.gallery.ordering.default_album') as $key => $value) {
            $this->output['params']['orderBy'][] = [$key, $value];
        }

        $data['albums'] = Gallery::listAlbum(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['albums']->firstItem();
        $data['albums']->withQueryString();

        $data['categories'] = Gallery::listCategory(
            [
                ['publish', 1],
                ['approval', 1]
            ],
            0,
            false
        );

        return view('apps.galleries.album.list', compact('data'), [
            'title' => __('gallery.name').' - '.__('gallery.album.data.name'),
            'breadcrumbs' => [
                __('gallery.name') => '',
                __('gallery.album.data.name') => ''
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

        $album = Gallery::listAlbum(
            $this->output['params']['filter'],
            5,
            false,
            $this->output['params']['orderBy']
        );
        $mapping = [];
        foreach ($album as $key => $value) {
            $mapping[] = [
                'id' => $value['id'],
                'title' => $value->fieldLang()['name']
            ];
        }
        
        $this->output['data'] = $mapping;

        return $this->done()->output;;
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
        $data['categories'] = Gallery::listCategory(
            [
                ['publish', 1],
                ['approval', 1]
            ],
            0,
            false
        );
        $data['templates'] = Master::listTemplate(
            [
                ['module', 'gallery_album'],
            ],
            0,
            false
        );

        return view('apps.galleries.album.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('gallery.album.name')
            ]),
            'routeBack' => route('gallery.album.list', $request->query()),
            'breadcrumbs' => [
                __('gallery.name') => '',
                __('gallery.album.data.name') => route('gallery.album.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\Gallery\GalleryAlbumRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(GalleryAlbumRequest $request): RedirectResponse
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
        
        $data = Gallery::createAlbum($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'gallery',
                'subsection' => 'create_album',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('gallery.album.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('gallery.album.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
        $data['album'] = Gallery::getAlbumModel(['id' => $id]);
        if (!$data['album'])
            return abort(404);

        $data['languages'] = $this->listLanguage();
        $data['categories'] = Gallery::listCategory(
            [
                ['publish', 1],
                ['approval', 1]
            ],
            0,
            false
        );
        $data['templates'] = Master::listTemplate(
            [
                ['module', 'gallery_album'],
            ],
            0,
            false
        );

        return view('apps.galleries.album.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('gallery.album.name')
            ]),
            'routeBack' => route('gallery.album.list', $request->query()),
            'breadcrumbs' => [
                __('gallery.name') => '',
                __('gallery.album.data.name') => route('gallery.album.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\Gallery\GalleryAlbumRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(GalleryAlbumRequest $request, int $id): RedirectResponse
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
        $oldData = Gallery::getAlbum($id);
        
        $data = Gallery::updateAlbum($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'gallery',
                'subsection' => 'update_album',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('gallery.album.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.album.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
        $album = Gallery::getAlbumModel(['id' => $id]);

        if ($album->menu()->count() > 0 || $album->widgets()->count() > 0) {
            return redirect()->back()->with('failed', __('alert.text.data_have_relation', [
                'attribute' => __('gallery.album.name')
            ]));
        }

        $input['updated_by'] = Auth::user()['id'];
        $input['publish'] = !$album['publish'];
        $data = Gallery::updateAlbum_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'gallery',
                'subsection' => ($data['publish'] ? 'publish' : 'draft').'_album',
                'attribute' => [
                    'icon' => $data['publish'] ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-circle',
                    'color' => $data['publish'] ? 'main' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.album.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
        $data = Gallery::updateAlbum_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'gallery',
                'subsection' => ($data['approval'] == 1 ? 'approved' : ($data['approval'] == 2 ? 'need_approval' : 'rejected')).'_album',
                'attribute' => [
                    'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                    'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.album.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
            Gallery::updateAlbum_PositionDrag([['id', $value]], $i);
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
        $data = Gallery::updateAlbum_ResetPosition();
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'gallery',
                'subsection' => 'reset_position_album',
                'attribute' => [
                    'icon' => 'fi fi-rr-reload',
                    'color' => 'secondary'
                ],
                'content' => null,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.album.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
        $data = Gallery::updateAlbum_Position([['id', $id]], $position);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'gallery',
                'subsection' => 'position_album_'.$request->input('type'),
                'attribute' => [
                    'icon' => $request->input('type') == 'up' ? 'fi fi-rr-caret-up' : 'fi fi-rr-caret-down',
                    'color' => 'secondary'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('gallery.album.name')
            ]));
        }

        return redirect()->back()->with('failed', Gallery::error());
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
        $oldData = Gallery::getAlbum($id);
        $delete = Gallery::forceDeleteAlbum([['id', $id]]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'gallery',
                'subsection' => 'delete_album',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('gallery.album.name')
            ]));
        } else {
            $this->setError(Gallery::error());
        }
        
        return $this->done()->output;
    }
}
