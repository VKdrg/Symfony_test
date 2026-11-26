<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\WorkPiece;
use App\Service\LoanService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class LoanController extends AbstractController
{
    #[Route('/workpiece/{id}/loan', name: 'app_loan', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function index(WorkPiece $workPiece, Request $request, LoanService $loanService, User $user): Response
    {
        //vérif token
        if (!$this->isCsrfTokenValid(
            'loan_' . $workPiece->getId(),
            $request->request->get('_token')
        )) {
            $this->addFlash('error', 'Jeton de sécurité invalide.');
            return $this->redirectToRoute('app_workpiece');
        }

        // réccup l'utilisateur connecté
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('Accès Refusé. Connectez-vous.');
        }

        try {
            $loan = $loanService->reserveWorkpiece(
                $user,
                $workPiece
            );
            $this->addFlash('success', sprintf(
                'Réservation confirmée ($copy %s) ! Votre réservation est valable 7 jours, jusqu\'au %s.',
                $loan->getIdCopy()->getInventoryCode(),
                $loan->getReservationDate()->modify('+7 days')->format('d/m/Y')
            )); //            ↳ fonction native qui permet de concaténer pls choses
        } catch (\RuntimeException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_workpiece');
    }
}
