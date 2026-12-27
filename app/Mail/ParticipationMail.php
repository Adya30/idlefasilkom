<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ParticipationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        $info = $this->data[0];

        return new Envelope(
            from: new Address($info['pengirim']),
        );
    }

    public function content(): Content
    {
        $data = $this->data[0];

        return new Content(
            view: 'mails.surat-partisipasi',
            with: [
                'tim' => $data['tim'],
                'kategori' => $data['kategori'],
                'peserta' => $data['peserta'],
            ],
        );
    }
}
