<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;
use SymfonyCasts\Bundle\VerifyEmail\VerifyEmailHelperInterface;

final class VerifyEmailController extends AbstractController
{
    #[Route('/email-verifier', name: 'email_verify', methods:['GET'])]
    public function EmailVerifier(
        Request $request,
        EntityManagerInterface $em,
        VerifyEmailHelperInterface $verifyEmailHelper
    ) : Response
    {
        // réccup id du user qui veut créer un lien
        $id = $request->query->get('id');

        // pour éviter les bêtises du user dans l'url
        if (!$id) {
            throw $this->createNotFoundException('Identifiant manquant.');
        }

        $user = $em->getRepository(User::class)->find($id);
        /**             ↳ méthode sf    ↳ quel Repo chercher
         * ___ autre option équivalente :
         * $user = $userRepository->find($id);      (avec import de UserRepository)
        */

        // arrêter le code si l'utilisateur n'existe pas
        if (!$user) {
            throw $this->createNotFoundException('Utilisateur introuvable.');
        }
    
        // vérif si compte déjà confirmé
        if ($user->isConfirmed()) {
            $this->addFlash('success', 'Votre compte a déjà été confirmé.');
            return $this->redirectToRoute('app_login');
        }

        // vérifier que le lien de confirmation n'est pas expiré
        try {
            $verifyEmailHelper->validateEmailConfirmationFromRequest($request, $user->getId(), $user->getEmail());
        } catch (VerifyEmailExceptionInterface $e)
        {
            $this->addFlash('error', 'Lien de confirmation invalide ou expiré.');
            return $this->redirectToRoute('app_login');
        }


        // si pas d'erreurs, confirmer le compte, puis enregistrer
        $user->setIsConfirmed(true);
        $em->flush();
        $this->addFlash('success', 'Votre compte a bien été confirmé.');
        return $this->redirectToRoute('app_login');
    }
}