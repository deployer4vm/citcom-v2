<?php

namespace App\Repositories\Content;

use App\Base\BaseRepository;
use App\Models\Content\ContentCategory;
use App\Models\Content\ContentPost;
use App\Models\Content\ContentPostMedia;
use App\Models\Content\ContentSection;
class Content extends BaseRepository implements \App\Contracts\Content
{
    use SectionTrait, CategoryTrait, PostTrait, PostMediaTrait;

    protected $autoResource = [
        'Section' => ContentSection::class,
        'Category' => ContentCategory::class,
        'Post' => ContentPost::class,
        'PostMedia' => ContentPostMedia::class
    ];

    protected $autoResourceSearchField = [
        'Section' => ['slug'],
        'Category' => ['slug'],
        'Post' => ['slug'],
    ];
}