<?php

namespace App\Repositories\Document;

use App\Base\BaseRepository;
use App\Models\Document\Document as ModelDocument;
use App\Models\Document\DocumentFile;

class Document extends BaseRepository implements \App\Contracts\Document
{
    use DocumentTrait, DocumentFileTrait;

    protected $autoResource = [
        'Document' => ModelDocument::class,
        'DocumentFile' => DocumentFile::class,
    ];

    protected $autoResourceSearchField = [
        'Document' => ['slug'],
    ];
}
