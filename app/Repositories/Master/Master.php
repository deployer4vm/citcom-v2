<?php

namespace App\Repositories\Master;

use App\Base\BaseRepository;
use App\Models\Master\Api;
use App\Models\Master\ApiLog;
use App\Models\Master\Tags\Tag;
use App\Models\Master\Template;
use App\Models\Master\Url;
use App\Repositories\Master\ApiTrait;

class Master extends BaseRepository implements \App\Contracts\Master
{
    use ApiTrait, UrlTrait, TemplateTrait, TagsTrait;

    protected $autoResource = [
        'Api' => Api::class,
        'ApiLog' => ApiLog::class,
        'Url' => Url::class,
        'Template' => Template::class,
        'Tags' => Tag::class
    ];

    protected $autoResourceSearchField = [
        'Api' => ['name', 'description', 'api_key', 'api_secret'],
        'Url' => ['slug'],
        'Template' => ['name'],
        'Tags' => ['slug'],
    ];
}