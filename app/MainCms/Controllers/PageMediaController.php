<?php

namespace App\MainCms\Controllers;

use App\Http\Controllers\Page\PageMediaController as ParentController;

use App\Facades\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PageMediaController extends ParentController
{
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
}