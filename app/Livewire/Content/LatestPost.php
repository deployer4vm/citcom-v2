<?php

namespace App\Livewire\Content;

use App\Facades\Content;
use Livewire\Component;

class LatestPost extends Component
{
    public function render()
    {
        $latest = Content::listPost(
            [
                ['publish', 1],
                ['approval', 1],
            ], 
            3, 
            false,
            [
                ['publish_time', 'DESC']
            ] 
        );

        return view('livewire.apps.content.latest-post', [
            'latest' => $latest
        ]);
    }
}
