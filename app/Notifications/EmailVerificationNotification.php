<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailVerificationNotification extends Notification
{
    public function __construct(#[\SensitiveParameter] private readonly string $code) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('auth.mail.verification_subject'))
            ->greeting(__('auth.mail.greeting'))
            ->line(__('auth.mail.verification_message'))
            ->line(__('auth.mail.verification_code', ['code' => $this->code]))
            ->line(__('auth.mail.verification_expiration', [
                'count' => config('auth.verification.code_expire'),
            ]));
    }
}
