<?php

namespace App\Livewire\Inquiry;

use App\Facades\Inquiry;
use Livewire\Component;

class TotalFormUnread extends Component
{
    public function render()
    {
        $total = Inquiry::totalFormUnread();;

        return view('livewire.apps.inquiry.total-form-unread', [
            'total' => $total
        ]);
    }
}
