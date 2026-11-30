<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use SymfonyCasts\Bundle\VerifyEmail\VerifyEmailHelperInterface;

final class RegisterService
{
    public function __construct(
        private UserRepository $userRepository,
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
        private EmailService $emailService,
        private VerifyEmailHelperInterface $verifyEmailHelper
    ) {}

    public function RegisterUser(
        string $firstName,
        string $lastName,
        string $email,
        string $password
    ): bool {

        if ($this->userRepository->findOneBy(['email' => $email])) {
            return false;
        }

        $user = new User();                     // instancier la classe
        $user->setLastName($user->getLastName());          // utiliser le setter pour appliquer la classe (ne pas oublier de set TOUS les champs)
        $user->setFirstName($user->getFirstName());
        $user->setEmail($user->getEmail());
        $user->setCreationDate(new \DateTimeImmutable());
        $user->setEditDate(new \DateTimeImmutable());
        $hashedPassword = $this->passwordHasher->hashPassword(
            $user,
            $user->getPassword()
        );
        $user->setPassword($hashedPassword);
        $user->setIsConfirmed(false);

        $this->em->persist($user);
        $this->em->flush();

        // générer le lien
        $urlConfirmation = $this->generateConfirmationLink();

        //envoyer le lien
        $this->emailService->sendconfirmationEmmail($user->getEmail(), $urlConfirmation);
        return true;
    }

    private function generateConfirmationLink(User $user) : string
    {
        $signatureComponents = '';

        $this->verifyEmailHelper->generateSignature(
            'email_verify',
            $user->getId(),
            $user->getEmail(),
            ['id' => $user->getId()]
        );

        return $signatureComponents->getSignedUrl();
    }
}

/** => RETURNS ERRORS :
 * error migration
 * (error $signatureComponenets) -> no more error here
 */