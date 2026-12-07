<?php

namespace App\Mail;

use App\Models\User;
use App\Support\EmailTemplate as T;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $plainPassword,
        public string $loginUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to '.T::BRAND.' - Your Member Account Credentials',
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
        $content = T::intro(
            'Welcome',
            'Welcome, '.$this->user->name.'!',
            'Your member account has been created. Log in to the member portal with the details below.'
        );

        $content .= T::table([
            ['Email address', (string) $this->user->email],
            ['Password', $this->plainPassword, 'font-family:Consolas,Menlo,monospace;letter-spacing:.05em;'],
        ]);

        $content .= T::button($this->loginUrl, 'Login to Member Portal');

        return T::layout(
            'Member portal',
            $content,
            'If you did not request this account, please contact our support team.'
        );
    }
}