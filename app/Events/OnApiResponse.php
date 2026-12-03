<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OnApiResponse
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $response_output,$response_httpcode;

    /**
     * Create a new event instance.
     *
     * @param Array $somthing somthing
     * 
     * @return void
     */
    public function __construct($responseOutput,$responseHttpcode)
    {
        $this->response_output = $responseOutput;
        $this->response_httpcode = $responseHttpcode;
    }
}
