<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemberWelcomeNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected string $setPasswordUrl,
        protected string $memberName
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to Buddy Location – Set Your Password')
            ->greeting("Hello {$this->memberName}!")
            ->line('Your Buddy Location member account has been created by our admin team.')
            ->line('Please click the button below to set your password and access your dashboard.')
            ->action('Set My Password', $this->setPasswordUrl)
            ->line('This link will expire in **1 hour**.')
            ->line('If you did not expect this email, please ignore it.')
            ->salutation('— Buddy Location Team');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
