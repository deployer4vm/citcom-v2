<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class Document extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \App\Contracts\Document::class;
    }
}
