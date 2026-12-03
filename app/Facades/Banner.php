<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class Banner extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return \App\Contracts\Banner::class;
    }
}