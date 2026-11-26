<?php

namespace App\Service;

use App\Entity\Loan;
use App\Entity\User;
use App\Entity\WorkPiece;
use App\Enum\ResaStatus;
use App\Repository\CopyRepository;
use App\Repository\LoanRepository;
use Doctrine\ORM\EntityManagerInterface;

class LoanService
{
    public function __construct(
        private LoanRepository $loanRepository,
        private EntityManagerInterface $em,
        private CopyRepository $copyRepository
    ) {}

    public function reserveWorkpiece(User $user, WorkPiece $workPiece): Loan
    {
        // vérifier si user a déjà emprunté cet exemplaire (dans le passey)
        $existingLoan = $this->loanRepository->findByWorkAndUser(
            $user,
            $workPiece
        );

        if ($existingLoan)      // si existe = déjà emprunté, donc msg err
        {
            throw new \RuntimeException('Vous avez déjà emprunté cette oeuvre.');
        }

        // trouver les exemplaires disponibles
        $availableCopy = $this->copyRepository->findOneBy([
            'workpiece' => $workPiece,
            'availability' => true
        ]);

        if (!$availableCopy) {// remplace $this->addFlash() ↴
            throw new \RuntimeException('Aucun exemplaire disponible.');
        }

        // créer la réservation
        $resaDate = new \DateTimeImmutable();

        $loan = new Loan();
        $loan->setUser($user);
        $loan->setIdCopy($availableCopy);
        $loan->setReservationDate($resaDate);
        $loan->setResaStatus(ResaStatus::RESERVED);

        // bloquer l'exemplaire
        $availableCopy->setAvailability(false);
        $this->em->persist($loan); // prepa enregistrement
        $this->em->flush(); // enregistrmeent

        return $loan;
    }
}