<?php

namespace App\Mail\Inquiry;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryForm extends Mailable
{
    use Queueable, SerializesModels;

    public $inquiry, $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($inquiry, $data)
    {
        $this->inquiry = $inquiry;
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $webname = config('cmsConfig.website.default.web_name');

        return new Envelope(
            from: new Address(config('mail.from.address'), $webname),
            subject: __('inquiry.mail.inquiry_form.name', [
                'attribute' => $this->inquiry->fieldLang()['name']
            ]),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mails.inquiry.inquiry-form',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
