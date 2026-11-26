<?php

namespace App\Controller\Admin;

use App\Entity\Loan;
use App\Enum\ResaStatus;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;

class LoanCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Loan::class;
    }


    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            DateTimeField::new('loan_date', 'Date d\'emprunt')->setRequired(false),
            DateTimeField::new('return_date_programmed', 'Date de retour prévu')->setRequired(false),
            DateTimeField::new('return_date_real', 'Date de retour réel')->setRequired(false),
            IntegerField::new('id_copy_id', 'Identifiant de l\'exemplaire'),
            IntegerField::new('user_id', 'Identifiant de l\'utilisateur'),
            DateTimeField::new('reservation_date', 'Date de réservation')->setRequired(false),
            ChoiceField::new('resa_status', 'Statut de réservation')
                ->setChoices([
                    'reserved' => ResaStatus::RESERVED,
                    'available' => ResaStatus::AVAILABLE,
                    'borrowed' => ResaStatus::BORROWED,
                    'cancelled' => ResaStatus::CANCELLED,
                    'returned' => ResaStatus::RETURNED,
                ])
        ];
    }
}
