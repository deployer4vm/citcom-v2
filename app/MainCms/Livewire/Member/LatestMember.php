<?php

namespace App\MainCms\Livewire\Member;

use App\MainCms\Facades\Member;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LatestMember extends Component
{
    public function render()
    {
        $latest = Member::listMember(
            [],
            5,
            false,
            [
                ['created_at', 'DESC']
            ]
        );

        return view('livewire.apps.member.latest-member', [
            'latest' => $latest
        ]);
    }
}
