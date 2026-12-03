<?php

namespace App\MainCms\Livewire\Content;

use App\Facades\Content;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LatestPost extends Component
{
    public function render()
    {
        $filter[] = ['publish', 1];
        $filter[] = ['approval', 1];

        if (Auth::user()->hasRole('member')) {
            $filter[] = ['created_by', Auth::user()->id];
            $filter[] = ['section_id', 1];
        }
        $latest = Content::listPost(
            $filter,
            5,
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
