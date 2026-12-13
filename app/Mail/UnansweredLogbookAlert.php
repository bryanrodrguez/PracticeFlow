<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Supervisor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UnansweredLogbookAlert extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Supervisor $supervisor,
        public readonly int $pendingCount,
        public readonly bool $escalatedToCareerHead = false,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->escalatedToCareerHead
            ? 'Alerta PracticeFlow: Tutor con bitácoras pendientes hace más de 14 días'
            : 'Recordatorio PracticeFlow: Tienes bitácoras pendientes por evaluar';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.unanswered-logbook-alert');
    }
}
