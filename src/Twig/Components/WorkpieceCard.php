<?php

namespace App\Twig\Components;
use App\Entity\WorkPiece;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class WorkpieceCard
{
    public WorkPiece $workpiece;
}