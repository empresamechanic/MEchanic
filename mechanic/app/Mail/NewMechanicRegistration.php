<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class NewMechanicRegistration extends Mailable
{
    use Queueable, SerializesModels;

    public $mechanic;

    public function __construct(User $mechanic)
    {
        $this->mechanic = $mechanic;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Novo Cadastro de Mecânico - MEchanic',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-mechanic',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
