<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserCreatedNotification extends Notification
{
    public function __construct(
        private readonly string $token,
        private readonly string $frontendUrl
    ) {}

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = "{$this->frontendUrl}/set-password?token={$this->token}&email=" . urlencode($notifiable->email);

        return (new MailMessage)
            ->subject('Welcome to Skilzz — Set Your Password')
            ->greeting("Hello, {$notifiable->first_name}!")
            ->line('An administrator has created an account for you on Skilzz.')
            ->line("Your role is: **{$notifiable->role}**")
            ->action('Set Your Password', $url)
            ->line('This link will expire in 60 minutes.')
            ->line('If you did not expect this email, you can safely ignore it.');
    }
}
