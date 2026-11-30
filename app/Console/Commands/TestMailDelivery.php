<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Mail\Message;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

#[Signature('civicpulse:mail-test {email}')]
#[Description('Send a test email to verify the configured SMTP connection')]
class TestMailDelivery extends Command
{
    public function handle(Mailer $mailer): int
    {
        $email = $this->argument('email');

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error(__('auth.cli.mail_test_invalid_email'));

            return self::FAILURE;
        }

        if (
            config('mail.default') !== 'smtp'
            || blank(config('mail.mailers.smtp.username'))
            || blank(config('mail.mailers.smtp.password'))
            || blank(config('mail.from.address'))
        ) {
            $this->error(__('auth.cli.mail_test_configuration_missing'));

            return self::FAILURE;
        }

        try {
            $mailer->raw(
                __('auth.mail.test_message'),
                function (Message $message) use ($email): void {
                    $message
                        ->to($email)
                        ->subject(__('auth.mail.test_subject'));
                },
            );
        } catch (TransportExceptionInterface $exception) {
            report($exception);
            $this->error(__('auth.cli.mail_test_failed'));

            return self::FAILURE;
        }

        $this->info(__('auth.cli.mail_test_sent', ['email' => $email]));

        return self::SUCCESS;
    }
}
