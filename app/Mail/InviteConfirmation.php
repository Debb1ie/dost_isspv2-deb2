<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InviteConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    protected $form;
    protected $password;
    protected $url;

    /**
     * Create a new message instance.
     */
    public function __construct($form, $password, $url)
    {
        $this->form = $form;
        $this->password = $password;
        $this->url = $url;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'DOST ISSP - Registration Confirmation'
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.invite_confirmation',
            with: [
                'lname' => $this->form['usr_lname'],
                'email' => $this->form['usr_email'],
                'password' => $this->password, 
                'url' => $this->url,
            ]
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
