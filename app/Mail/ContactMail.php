<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;
    public $form_data;
    /**
     * Create a new message instance.
     */
    public function __construct(array $form_data)
    {
        $this->form_data = $form_data;
    }

    public function build()
    {
        return $this->view('email.contact')->subject('New Submission through form.')
            ->with([
                'name' => $this->form_data['first_name'],
                'email' => $this->form_data['email'],
                'phone' => $this->form_data['phone'],
                'messages' => $this->form_data['message'],
            ]);
    }
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Contact Mail',
            
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            // view: 'view.name',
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
