<?php

namespace App\MainCms\Controllers;

use App\Base\BaseController;

class WidgetController extends BaseController
{
    public function __construct()
    {
        if (
            config('cmsConfig.website.system.is_single_page') || 
            !config('cmsConfig.module.widget.active')
        ) {
            return abort(404);
        }
    }
}