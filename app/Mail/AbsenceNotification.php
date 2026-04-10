<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Eleve;
use App\Models\Absence;

class AbsenceNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $eleve;
    public $absence;

    public function __construct(Eleve $eleve, Absence $absence)
    {
        $this->eleve = $eleve;
        $this->absence = $absence;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vos absences',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.absence-notification',
        );
    }

    public function build()
    {
        return $this->from('eemssoufiane@gmail.com', 'Eleve Portal');
    }
}