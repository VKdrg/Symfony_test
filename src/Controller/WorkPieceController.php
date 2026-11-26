<?php

namespace App\Controller;

use App\Entity\WorkPiece;
use App\Entity\WorkType;
use App\Form\WorkpieceType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\WorkPieceRepository;
use Doctrine\ORM\EntityManagerInterface;

final class WorkPieceController extends AbstractController
{
    #[Route('/workpiece', name: 'app_workpiece')]           // route qui affiche toutes les oeuvres
    public function index(WorkPieceRepository $WorkPieceRepository): Response
    {
        // réccupérer toutes les oeuvres de la DB
        $works = $WorkPieceRepository->findAll();

        return $this->render('work_piece/index.html.twig', [
            'works' => $works,
        ]);
    }

    #[Route('/workpiece/search', name: 'search_workpiece')]
    public function search(WorkPieceRepository $WorkPieceRepository, Request $request)
    {
        $title = $request->query->get('title');     // possiblement déprécié/ pas v.8                                   // CRUD - READ : ->get()

        if ($title) {
            $foundWorks = $WorkPieceRepository->search($title);
        }

        return $this->render('work_piece/search.html.twig', [
            'works' => $foundWorks,
            'title' => $title
        ]);
    }

    #[Route('/workpiece/{id}', name: 'display_workpiece', requirements: ['id' => '\d+'])]      // requirements c'est un Regex qui exige un id avec que des chiffres
    public function displayWorkpiece(int $id, WorkPieceRepository $WorkPieceRepository): Response
    {
        // aller chercher les infos dans la DB & s'assurer que l'oeuvre existe
        $workpiece = $WorkPieceRepository->find($id);
        
        // vérifier que l'oeuvre existe
        if (!$workpiece) {
            throw $this->createNotFoundException('Work not found.');
        }

        // envoyer ça a Twig
        return $this->render('work_piece/displayWorkpiece.html.twig');
    }

    #[Route('/workpiece/addwork', name: 'add_workpiece', methods: ['GET', 'POST'])]                                     // CRUD - CREATE : créer route
    public function addWorkpiece(Request $request, EntityManagerInterface $em)
    //                              ⮤ pcq requête HTTP      ⮤ pcq jspu T.T
    {
        $workpiece = new WorkPiece();
        $form = $this->createForm(WorkpieceType::class, $workpiece);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($workpiece); // enregistrer
            $em->flush();
            
            $this->addFlash('success', 'L\'oeuvre a bien été ajoutée.');
            return $this->redirectToRoute('app_workpiece'); // nom de la route et non l'url
        } elseif ($form->isSubmitted()) {
            $this->addFlash('error', 'L\'enregistrement.');
        }

        return $this->render('work_piece/addWorkpiece.html.twig');
    }

    #[Route('workpiece/{id}/edit', name: 'edit_workpiece', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]    // CRUD - UPDATE        --> ne pas oublier les methodes
    public function editWorkpiece(int $id, Request $request, EntityManagerInterface $em, WorkPieceRepository $workPieceRepository): Response
    {
        //trouver dans la DB l'oeuvre à modifier
        $workpiece = $workPieceRepository->find($id);
        
        // vérifier que l'oeuvre existe dans la DB
        if (!$workpiece) {
            throw $this->createNotFoundException('Work not found.');
        }

        // vérif aussi par le form
        $form = $this->createForm(WorkType::class, $workpiece);
        $form->handleRequest($request);

        // vérifier que le form est submitted et valid
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();                       // ne pas oublier d'appeller $em sinon ça se sauvegarde pas
            return $this->redirectToRoute('app_workpiece');
        }

        return $this->render('editWorkpiece.html.twig', [
            'form' => $form->createView(),      // créer la view
            'workpiece' => $workpiece,          // passer l'oeuvre à modifier
        ]);
    }

    #[Route('oeuvre/{id}/delete', name: 'delete_workpiece', requirements: ['id' => '\d+'], methods:'POST')]             // CRUD - DELETE
    public function deleteWorkpiece(int $id, Request $request, EntityManagerInterface $em, WorkPieceRepository $workPieceRepository) : Response 
    {
        // trouver dans la DB
        $workpiece = $workPieceRepository->find($id);
        
        // vérifier que l'oeuvre existe dans la DB
        if (!$workpiece) {
            throw $this->createNotFoundException('Work not found.');
        }

        // sécurité : vérifier la provenance de l'action (vérifier le token csrf que pour supprimer)
        if ($this->isCsrfTokenValid(
            'delete' . $workpiece->getId(),     // récupère l'id de l'oeuvre
            $request->request->get('_token')    // récupère le token envoyé automatiquement par le form
        ))
        {
            $em->remove($workpiece);            // remove() = fonction native
            $em->flush();                       // flush = fonction native
            $this->addFlash('success', 'L\'oeuvre a bien été modifiée.');
        }
        return $this->redirectToRoute('app_workpiece');
    }
}