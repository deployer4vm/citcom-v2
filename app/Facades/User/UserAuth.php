<?php

namespace App\Facades\User;

use Illuminate\Support\Facades\Facade;

class UserAuth extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return \App\Contracts\User\UserAuth::class;
    }
}