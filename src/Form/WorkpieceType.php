<?php

namespace App\Form;

use App\Entity\Author;
use App\Entity\Category;
use App\Entity\WorkPiece;
use App\Entity\WorkType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WorkpieceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {//                             ⮤ interface spéciale pour les forms
        $builder
            ->add('title')
            ->add('release_date', DateType::class, [ // ⭠ DateType::class pour 
                'widget' => 'single_text',
                'widget' => 'datetime_immutable' // ⭠ indiquer à PHP le type de valeur
            ])
            ->add('workType', EntityType::class, [ // ⭠ EntityType::WorkType pour empêcher le user d'entrer n'importe quoi (fait référence à une classe)
                'class' => WorkType::class,
                'choice_label' => 'libelle', // -> nom du champ dans la DB
                'placeholder' => 'Choose a type' // ⭠ en gros, c'est du HTML converti en PHP, tout ça c'est des options
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'nom', // ⭠ remplacer id par nom de la categorie
                'multiple' => true,
                'expanded' => false // ⭠ pour présenter les types sous forme de liste déroulante
            ])
            ->add('author', EntityType::class, [
                'class' => Author::class,
                'choice_label' => function (Author $author) {return $author->getLastName() . ' ' . $author->getFirstName();}, // ⭠ comme l'auteur à les champs 'nom' et 'prenom' on fait une fonction anonye pour concaténer les 2
                'multiple' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => WorkPiece::class,
        ]);
    }
}
// ⮤ ensuite on crée le fichier templates > Oeuvre > ajouterOeuvre.html.twig (le mien c'est addWorkpiece.html.twig)