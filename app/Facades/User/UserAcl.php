<?php

namespace App\Facades\User;

use Illuminate\Support\Facades\Facade;

class UserAcl extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return \App\Contracts\User\UserAcl::class;
    }
}