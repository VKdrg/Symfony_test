<?php

namespace App\Twig\Components;

use App\Repository\WorkPieceRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\LiveComponent\Attribute\LiveProp;


#[AsLiveComponent]
final class SearchWorkpiece
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)] // composant UX importé
    public string $search = '';   // texte du champ de la barre de recherche

    public function __construct(
        private WorkPieceRepository $workpieceRepository
    ) {}

    public function getWorkpiece(): array
    {
        if ($this->search === '') { // si pas rien dans la barre de recherche, afficher toutes les oeuvres
            return $this->workpieceRepository->findAll();
        }
        //                                                    ↱ $this->search pour accéder à la variable déclarée avec LiveProp
        return $this->workpieceRepository->searchTitle($this->search);
        //                                      ↳ fonction vient de WorkpieceRepository
    }
}
