<?php

namespace App\Http\Controllers\Feature;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FilemanagerController extends Controller
{
    public function __construct()
    {
        if (!config('cmsConfig.module.feature.active_childs.filemanager')) {
            return abort(404);
        }
    }

    /**
     * index
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        return view('apps.features.filemanager', [
            'title' => __('feature.filemanager.name'),
            'breadcrumbs' => [
                __('feature.name') => '',
                __('feature.filemanager.name') => ''
            ]
        ]);
    }
}
