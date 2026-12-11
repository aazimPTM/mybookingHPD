<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingEmail extends Mailable
{
    use Queueable, SerializesModels;

    protected Booking $booking;

    /**
     * Create a new message instance.
     */
    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $id = $this->booking->getId();
        $subject = 'MyBookingHPD - 📝 Booking Application #' . $id;
        if ($this->booking->status == 'approved') {
            $subject = 'MyBookingHPD - ✅ Booking Approved #' . $id;
        } elseif ($this->booking->status == 'rejected') {
            $subject = 'MyBookingHPD - ❌ Booking Rejected - #' . $id;
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $view = 'emails.new_booking';
        if ($this->booking->status == 'approved') {
            $view = 'emails.approved_booking';
        } elseif ($this->booking->status == 'rejected') {
            $view = 'emails.rejected_booking';
        }

        return new Content(
            view: $view,
            with: [
                'booking' => $this->booking,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
