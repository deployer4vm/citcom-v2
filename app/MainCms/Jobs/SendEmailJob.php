<?php

namespace App\MainCms\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\MainCms\Mail\AnnounceNotification;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $mail;
    protected $data;

    public function __construct($mail, $data)
    {
        $this->mail = $mail;
        $this->data = $data;
    }

    public function handle()
    {
        Mail::to($this->mail)->send(new AnnounceNotification([
            'title' => $this->data->fieldLang()['title'],
            'intro' => $this->data->fieldLang()['intro'],
            'content' => $this->data->fieldLang()['content'],
        ]));
    }
}
