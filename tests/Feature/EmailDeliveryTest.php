<?php

namespace Tests\Feature;

use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Mail\Message;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class EmailDeliveryTest extends TestCase
{
    public function test_test_mail_command_refuses_incomplete_smtp_configuration(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.username' => '',
            'mail.mailers.smtp.password' => '',
            'mail.from.address' => '',
        ]);

        $this->artisan('civicpulse:mail-test', [
            'email' => 'citizen@example.test',
        ])
            ->expectsOutput(__('auth.cli.mail_test_configuration_missing'))
            ->assertExitCode(1);
    }

    public function test_test_mail_command_sends_to_the_requested_address_when_configured(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.username' => 'sender@gmail.com',
            'mail.mailers.smtp.password' => 'test-app-password',
            'mail.from.address' => 'sender@gmail.com',
        ]);

        $mailer = $this->mock(Mailer::class);
        $mailer->shouldReceive('raw')
            ->once()
            ->withArgs(function (string $body, \Closure $callback): bool {
                $this->assertSame(__('auth.mail.test_message'), $body);

                $message = new Message(new Email);
                $callback($message);

                $this->assertSame(
                    'citizen@example.test',
                    $message->getSymfonyMessage()->getTo()[0]->getAddress(),
                );
                $this->assertSame(__('auth.mail.test_subject'), $message->getSymfonyMessage()->getSubject());

                return true;
            });

        $this->artisan('civicpulse:mail-test', [
            'email' => 'citizen@example.test',
        ])
            ->expectsOutput(__('auth.cli.mail_test_sent', ['email' => 'citizen@example.test']))
            ->assertSuccessful();
    }

    public function test_test_mail_command_reports_smtp_transport_failures(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.username' => 'sender@gmail.com',
            'mail.mailers.smtp.password' => 'test-app-password',
            'mail.from.address' => 'sender@gmail.com',
        ]);

        $mailer = $this->mock(Mailer::class);
        $mailer->shouldReceive('raw')
            ->once()
            ->andThrow(new TransportException('SMTP connection failed.'));

        $this->artisan('civicpulse:mail-test', [
            'email' => 'citizen@example.test',
        ])
            ->expectsOutput(__('auth.cli.mail_test_failed'))
            ->assertExitCode(1);
    }

    public function test_test_mail_command_rejects_an_invalid_email_address(): void
    {
        $this->artisan('civicpulse:mail-test', [
            'email' => 'not-an-email',
        ])
            ->expectsOutput(__('auth.cli.mail_test_invalid_email'))
            ->assertExitCode(1);
    }
}
