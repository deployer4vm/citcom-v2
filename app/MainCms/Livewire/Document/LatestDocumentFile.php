<?php

namespace App\MainCms\Livewire\Document;

use App\Facades\Document;
use Livewire\Component;

class LatestDocumentFile extends Component
{
    public function render()
    {

        $filter[] = ['publish', 1];
        $filter[] = ['approved', 1];
        $filter[] = ['document_id', 1];
        $latest = Document::listDocumentFile(
            $filter,
            5,
            false,
            [
                ['created_by', 'DESC']
            ]
        );

        return view('livewire.apps.document.latest-document-file', [
            'latest' => $latest
        ]);
    }
}
