<?php

namespace App\MainCms\Facades;

use Illuminate\Support\Facades\Facade;

class Member extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return \App\MainCms\Contracts\Member::class;
    }
}