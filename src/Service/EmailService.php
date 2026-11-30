<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class EmailService
{
    public function __construct(
        private MailerInterface $mailer
    ) {}

    public function sendconfirmationEmmail(
        string $userEmail,
        string $confirmationURL
    ) : void
    {
        $email = (new Email())
            ->from('sender@example.com')
            ->to($userEmail)
            ->subject('Account confirmation')
            // ->text('Cliquez sur ce lien pour confirmer votre compte.')
            ->html('
                <h1>Bienvenue ou whatever</h1>
                <p>Pour activer votre compte, cliquez sur le lien suivant : <a href="' . htmlspecialchars($confirmationURL, ENT_QUOTES, 'UTF-8') .'">Confirmer le compte</a>.</p>
            ');
        $this->mailer->send($email);
    }

}


/**___MAIL DE BIENVENUE
 *  public function sendWelcomeEmail(string $userEmail): void
 *  {
 *      $email = (new Email())
 *           ->from('email@example.com')
 *          ->to($userEmail)
 *          ->subject('Example subject of the email')
 *          ->text('Content of the email\' body');
 *  }
 */