<?php

namespace App\Mail;

use App\Models\Pembayaran;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoicePembayaranMail extends Mailable
{
    use Queueable, SerializesModels;

    public const WHATSAPP_GROUP_URL = 'https://chat.whatsapp.com/KlygR7NyNyBIeOVM40xoY3?s=cl&p=a&iam=2';

    public function __construct(public Pembayaran $pembayaran)
    {
        $this->pembayaran->loadMissing(['pendaftaran.kegiatan', 'pendaftaran.volunteer']);
    }

    public function envelope(): Envelope
    {
        $namaKegiatan = $this->pembayaran->pendaftaran?->kegiatan?->Nama_Kegiatan ?? 'Kegiatan Ranah Rengkuh';

        return new Envelope(
            subject: 'Invoice Pembayaran Kegiatan - '.$namaKegiatan,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice-pembayaran',
            with: [
                'pembayaran' => $this->pembayaran,
                'pendaftaran' => $this->pembayaran->pendaftaran,
                'volunteer' => $this->pembayaran->pendaftaran?->volunteer,
                'kegiatan' => $this->pembayaran->pendaftaran?->kegiatan,
                'whatsappGroupUrl' => self::WHATSAPP_GROUP_URL,
            ],
        );
    }
}
