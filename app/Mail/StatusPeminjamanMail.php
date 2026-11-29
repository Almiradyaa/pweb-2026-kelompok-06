<?php

namespace App\Mail;

use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatusPeminjamanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $peminjaman;

    /**
     * Buat instance pesan email baru.
     */
    public function __construct(Peminjaman $peminjaman)
    {
        $this->peminjaman = $peminjaman;
    }

    /**
     * Dapatkan subjek email.
     */
    public function envelope(): Envelope
    {
        $statusText = ($this->peminjaman->status === 'dipinjam') ? 'Disetujui ✨' : 'Ditolak ❌';

        return new Envelope(
            subject: "Update Peminjaman e-Book Bata Butu: Status {$statusText}",
        );
    }

    /**
     * Dapatkan konten template Blade email.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.status-peminjaman',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}