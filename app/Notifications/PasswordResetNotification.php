<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class PasswordResetNotification extends ResetPassword
{
    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject(__('auth.mail.password_reset_subject'))
            ->greeting(__('auth.mail.greeting'))
            ->line(__('auth.mail.password_reset_message'))
            ->action(__('auth.mail.reset_action'), $url)
            ->line(__('auth.mail.password_reset_expiration', [
                'count' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire'),
            ]))
            ->line(__('auth.mail.password_reset_ignore'));
    }
}
