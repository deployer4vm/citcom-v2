<?php

namespace App\Services\Translation;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Translation\FileLoader;

class DistributedFileLoader extends FileLoader
{
    /**
     * Create a new file loader instance.
     *
     * @param  \Illuminate\Filesystem\Filesystem  $files
     * @param  string  $path
     * @return void
     */
    public function __construct(Filesystem $files, array $paths = [])
    {
        parent::__construct($files, $paths);
    }
}
