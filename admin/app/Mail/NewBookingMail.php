<?php

namespace App\Mail;

use App\Models\Booking;
use App\Support\EmailTemplate as T;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewBookingMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking
    ) {}

    public function envelope(): Envelope
    {
        $memberName = $this->booking->user?->name ?: 'Member';

        return new Envelope(
            subject: 'New Booking Request: '.$memberName,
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
        $memberName = $booking->user?->name ?: 'A member';

        $content = T::intro(
            'New booking',
            $memberName.' requested a booking',
            'Pending admin approval · Booking #'.$booking->id
        );

        $content .= T::table([
            ['Booking ID', (string) $booking->id],
            ['Member', $booking->user?->name ?: 'N/A'],
            ['Email', $booking->user?->email ?: 'N/A'],
            ['Booked for', $booking->booked_for_name ?: 'N/A'],
            ['Room', $booking->room?->name ?: 'N/A'],
            ['Schedule', T::bookingSchedule($booking)],
            ['Mode', ucwords(str_replace('_', ' ', $booking->mode ?: 'N/A'))],
            ['Status', ucfirst((string) ($booking->status ?: 'pending'))],
        ]);

        return T::layout('New member booking request', $content, 'Review this request in the admin panel to approve or decline it.');
    }
}