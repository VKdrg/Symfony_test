<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class EmailService
{
    public function __construct(
        private MailerInterface $mailer
    ) {}

    public function sendWelcomeEmail(string $userEmail): void
    {
        $email = (new Email())
            ->from('email@example.com')
            ->to($userEmail)
            ->subject('Example subject of the email')
            ->text('Content of the email\' body');
    }
}
