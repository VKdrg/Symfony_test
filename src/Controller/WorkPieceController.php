<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\WorkPieceRepository;

final class WorkPieceController extends AbstractController
{
    #[Route('/workpiece', name: 'app_workpiece')]
    public function index(WorkPieceRepository $WorkPieceRepository): Response
    {
        // réccupérer toutes les oeuvres de la DB
        $works = $WorkPieceRepository->findAll();

        return $this->render('work_piece/index.html.twig', [
            'controller_name' => 'WorkPieceController',
        ]);
    }

    #[Route('/workpiece/search', name: 'display_workpiece')]

    public function search(WorkPieceRepository $WorkPieceRepository, Request $request)
    {
        $title = $request->query->get('title');     // possiblement déprécié/ pas v.8

        if ($title) {
            $foundWorks = $WorkPieceRepository->search($title);
        }

        return $this->render('workpiece/search.html.twig', [
            'works' => $foundWorks,
            'title' => $title
        ]);
    }
}