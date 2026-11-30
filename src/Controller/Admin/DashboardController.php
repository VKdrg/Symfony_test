<?php

namespace App\Controller\Admin;

use App\Controller\Admin\WorkPieceCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(private AdminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    public function index(): Response
    {//                         ⮤ importer ça pour générer l'URL admin
        return $this->redirect(
            $this->adminUrlGenerator
                ->setController(WorkPieceCrudController::class)
                ->setAction(Action::INDEX)
                ->generateUrl()
        );

        


        // Option 1. You can make your dashboard redirect to some common page of your backend
        // return $this->redirectToRoute('admin_user_index');

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirectToRoute('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        // return $this->render('some/path/my-dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Library');
    }

    public function configureMenuItems(): iterable
    {//      créer tout ça ↴
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        
        // gestion du catalogue
        yield MenuItem::section('Catalogue');

        yield MenuItem::linkTo(WorkPieceCrudController::class, 'Works', 'fas fa-book');
        yield MenuItem::linkTo(AuthorCrudController::class, 'Authors', 'fas fa-pen-nib');
        yield MenuItem::linkTo(CategoryCrudController::class, 'Categories', 'fas fa-neuter');
        yield MenuItem::linkTo(WorkTypeCrudController::class, 'Types', 'fas fa-file-circle-question');
        //                        ⮤ CRUD Controller               ⮤ nom ds menu         ⮤ icones FontAwesome
        
        // gestion des exemplaires
        yield MenuItem::section('Gestion des exemplaires');
        yield MenuItem::linkTo(CopyCrudController::class, 'Copies', 'fas fa-clone');

        // gestion des users
        yield MenuItem::section('Gestion des utilisateurs');
        yield MenuItem::linkTo(UserCrudController::class, 'Users', 'fas fa-circle-user');
        yield MenuItem::linkTo(LoanCrudController::class, 'Loans', 'fas fa-book-bookmark');
    }
}
