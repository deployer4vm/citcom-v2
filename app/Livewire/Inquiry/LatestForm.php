<?php

namespace App\Livewire\Inquiry;

use App\Facades\Inquiry;
use Livewire\Component;

class LatestForm extends Component
{
    public function render()
    {
        $latest = Inquiry::listForm(
            [], 
            5, 
            false,
            [
                ['submit_time', 'DESC']
            ] 
        );

        return view('livewire.apps.inquiry.latest-form', [
            'latest' => $latest
        ]);
    }
}
