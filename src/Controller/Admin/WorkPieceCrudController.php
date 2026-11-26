<?php

namespace App\Controller\Admin;

use App\Entity\WorkPiece;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class WorkPieceCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return WorkPiece::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('title', 'Title'),
            DateTimeField::new('release_date', 'Release date')->setFormat('dd/MM/YYYY'),
            AssociationField::new('workType', 'Support type'),
            AssociationField::new('category', 'Category(ies)'),
            AssociationField::new('author', 'Author(s)')
        ];
    }
}
