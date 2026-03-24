<?php

namespace App\Mail;

use App\Models\Borrowing;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BorrowingConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Borrowing $borrowing)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Library Borrowing Confirmation - ' . $this->borrowing->book->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.borrowing-confirmation',
        );
    }
}
