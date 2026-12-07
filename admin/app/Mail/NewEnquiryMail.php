<?php

namespace App\Mail;

use App\Models\ContactForm;
use App\Support\EmailTemplate as T;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewEnquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContactForm $contactForm
    ) {}

    public function envelope(): Envelope
    {
        $form = $this->contactForm;

        return new Envelope(
            // Reply goes straight to the visitor when they left an email.
            replyTo: $form->email ? [new Address($form->email, $form->full_name)] : [],
            subject: 'New Lead Submission: '.$form->full_name,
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
        $form = $this->contactForm;
        $submittedAt = ($form->created_at?->timezone('Asia/Kolkata') ?? now('Asia/Kolkata'))->format('d M Y, h:i A');

        $content = T::intro(
            'New lead',
            $form->full_name.' is looking for a workspace',
            'Submitted on '.$submittedAt.' IST'
        );

        $content .= T::table([
            ['Full name', (string) $form->full_name],
            ['Email address', $form->email ?: 'Not provided'],
            ['Phone number', (string) $form->phone],
            ['Team size', T::teamSizeLabel($form->team_size)],
            ['Industry', $form->industry ?: 'Not specified'],
            ['How they heard about us', T::sourceLabel($form->source)],
        ]);

        $content .= T::messageBox(
            'Requirements / message',
            $form->description ?: 'No additional requirements provided.'
        );

        $footer = 'Reply to this email to contact the visitor'
            .($form->email ? ', or call '.$form->phone.'.' : ' (no email address was provided).');

        return T::layout('New workspace consultation request', $content, $footer);
    }
}