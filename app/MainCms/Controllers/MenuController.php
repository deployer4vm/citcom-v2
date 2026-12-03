<?php

namespace App\MainCms\Controllers;

use App\Base\BaseController;

class MenuController extends BaseController
{
    public function __construct()
    {
        if (
            config('cmsConfig.website.system.is_single_page') || 
            !config('cmsConfig.module.menu.active')
        ) {
            return abort(404);
        }
    }
}