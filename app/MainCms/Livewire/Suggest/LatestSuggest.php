<?php

namespace App\MainCms\Livewire\Suggest;

use App\MainCms\Models\Suggest;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LatestSuggest extends Component
{
    public function render()
    {
        $latest = Suggest::orderBy('created_at', 'desc')->paginate(5);

        return view('livewire.apps.suggest.latest-suggest', [
            'latest' => $latest
        ]);
    }
}
