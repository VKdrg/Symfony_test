<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\EmailService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class RegisterController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher, EmailService $emailService): Response
    {   // vérifier que la méthod est bien POST, et réccup les données dans les champs
        if ($request->isMethod('POST')) {
            $email = trim($request->request->get('email'));             // ici get('email') correspond à la valeur dans l'attribut html name="" du render twig
            $password = trim($request->request->get('password'));       // ne pas oublier de set TOUS les champs (y compris first/last Name)
            $lastName = trim($request->request->get('lastname'));
            $firstName = trim($request->request->get('firstname'));
            // pas date créa pcq timestamp

            // vérifier le token CSRF
            if (!$this->isCsrfTokenValid(
                'register',             // ne fait référence à rien so far, 
                $request->request->get('_csrf_token')
            )) {
                throw $this->createAccessDeniedException('Invalid CSRF Token. Oopsies.');
            }

            // vérifier les champs email et password
            if ($email === '' || $password === '') {
                $this->addFlash('error', 'All fields are mandatory.');      // préciser type de msg, contenu
                return $this->redirectToRoute('app_register');
            }

            // vérifier si l'email est déjà utilisé dans la DB
            $existingUser = $em
                ->getRepository(User::class)
                ->findOneBy(['email' => $email]);

            // si le user existe, msg d'erreur (pcq = doublon mail dans la DB)
            if ($existingUser) {
                $this->addFlash('error', 'Email already in use.');
                return $this->redirectToRoute('app_register');
            }

            // si email pas in use, créer nouveau User
            $user = new User();                     // instancier la classe
            $user->setLastName($lastName);          // utiliser le setter pour appliquer la classe (ne pas oublier de set TOUS les champs)
            $user->setFirstName($firstName);
            $user->setEmail($email);
            $user->setCreationDate(new \DateTimeImmutable());
            $user->setEditDate(new \DateTimeImmutable());

            $hashedPassword = $passwordHasher->hashPassword(
                $user,
                $password
            );
            $user->setPassword($hashedPassword);

            // enregistrer dans la DB
            $em->persist($user);
            $em->flush();

            // envoyer un email de bienvenue / confirmation de compte 
            $emailService->sendWelcomeEmail($user->getEmail());

            $this->addFlash('success', 'User successfully created.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('register/register.html.twig', [
            'controller_name' => 'RegisterController',
        ]);
    }
    // public function index(): Response
    // {
    //     return $this->render('register/register.html.twig', [
    //         'controller_name' => 'RegisterController',
    //     ]);
    // }
}
