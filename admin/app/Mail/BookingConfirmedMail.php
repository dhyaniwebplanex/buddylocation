<?php

namespace App\Mail;

use App\Models\Booking;
use App\Support\EmailTemplate as T;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking
    ) {}

    public function envelope(): Envelope
    {
        $room = $this->booking->room?->name ?: 'Room';

        return new Envelope(
            subject: 'Booking Confirmed: '.$room,
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: $this->buildHtml(),
        );
    }

    protected function buildHtml(): string
    {
        $booking = $this->booking;
        $memberName = $booking->user?->name ?: 'there';

        $content = T::intro(
            'Confirmed',
            'Your booking is confirmed',
            'Hi '.$memberName.', we have confirmed your booking. Details below.'
        );

        $content .= T::table([
            ['Booking ID', (string) $booking->id],
            ['Booked for', $booking->booked_for_name ?: 'N/A'],
            ['Room', $booking->room?->name ?: 'N/A'],
            ['Schedule', T::bookingSchedule($booking)],
            ['Mode', ucwords(str_replace('_', ' ', $booking->mode ?: 'N/A'))],
            ['Status', ucfirst((string) ($booking->status ?: 'confirmed'))],
        ]);

        return T::layout('Booking confirmation', $content);
    }
}