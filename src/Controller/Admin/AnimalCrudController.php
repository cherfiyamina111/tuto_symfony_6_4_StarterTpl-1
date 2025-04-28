<?php

namespace App\Controller\Admin;

use App\Entity\Animal;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;

class AnimalCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Animal::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('nom'),
            TextareaField::new('description'),
            ImageField::new('image')
                ->setBasePath('uploads/images')
                ->setUploadDir('public/uploads/images')
                ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
                ->setRequired(false),
            TextField::new('race'),
            IntegerField::new('age'),
            TextField::new('sexe'),
            TextField::new('espece'),
            TextField::new('taille'),
            NumberField::new('poids'),
            TextField::new('couleur'),
            BooleanField::new('sterilise'),
            BooleanField::new('vaccine'),
            BooleanField::new('identifie'),
            BooleanField::new('carnetSante'),
            TextareaField::new('antecedents'),
            TextareaField::new('caractere'),
            BooleanField::new('sociableAnimaux'),
            BooleanField::new('sociableEnfants'),
            TextareaField::new('habitudes'),
            TextField::new('lieu'),
            TextField::new('ville'),
            TextField::new('environnement'),
            NumberField::new('fraisAdoption'),
            DateTimeField::new('dateArrivee'),
            DateTimeField::new('datePublication'),
            TextField::new('statut'),
        ];
    }
}
