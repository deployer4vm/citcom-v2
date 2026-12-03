<?php

namespace App\Repositories\Gallery;

use App\Base\BaseRepository;
use App\Models\Gallery\GalleryAlbum;
use App\Models\Gallery\GalleryCategory;
use App\Models\Gallery\GalleryFile;

class Gallery extends BaseRepository implements \App\Contracts\Gallery
{
    use CategoryTrait, AlbumTrait, FileTrait;

    protected $autoResource = [
        'Category' => GalleryCategory::class,
        'Album' => GalleryAlbum::class,
        'File' => GalleryFile::class
    ];

    protected $autoResourceSearchField = [
        'Category' => ['slug'],
        'Album' => ['slug'],
    ];
}