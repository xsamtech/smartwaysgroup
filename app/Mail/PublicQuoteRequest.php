<?php

namespace App\Mail;

use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PublicQuoteRequest extends Mailable
{
    public function __construct(public readonly array $quote, private readonly array $uploads) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->quote['email'])],
            subject: 'SmartWays Group | RFQ',
        );
    }

    public function content(): Content
    {
        return new Content(text: 'public.quote-email');
    }

    public function attachments(): array
    {
        return array_map(fn (UploadedFile $file): Attachment => Attachment::fromPath($file->getPathname())
            ->as($file->getClientOriginalName()), $this->uploads);
    }
}
