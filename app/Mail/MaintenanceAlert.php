<?php

namespace App\Mail;

use App\Models\Aset;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MaintenanceAlert extends Mailable
{
    use Queueable, SerializesModels;

    public $aset;
    public $status; // 'urgent' atau 'pending'

    /**
     * Create a new message instance.
     */
    public function __construct(Aset $aset, string $status = 'pending')
    {
        $this->aset = $aset;
        $this->status = $status;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match($this->status) {
            'urgent' => '⚠️ URGENT: Aset '.$this->aset->kode_aset.' Butuh Maintenance Segera',
            'pending' => '📋 Reminder: Aset '.$this->aset->kode_aset.' Butuh Maintenance',
            default => 'Maintenance Alert: '.$this->aset->kode_aset
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.maintenance-alert',
            with: [
                'aset' => $this->aset,
                'status' => $this->status,
                'urgency' => $this->status === 'urgent' ? 'Sangat Mendesak' : 'Dalam Waktu Dekat',
                'daysUntil' => $this->aset->next_maintenance ? now()->diffInDays($this->aset->next_maintenance) : '-',
            ]
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
