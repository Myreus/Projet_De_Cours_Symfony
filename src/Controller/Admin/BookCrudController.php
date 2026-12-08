<?php

namespace App\Controller\Admin;

use App\Entity\Book;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
<<<<<<< HEAD
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
=======
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
>>>>>>> 31d8515d1b68715fb0767c03e7540be82edc0b02
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

class BookCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Book::class;
    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
<<<<<<< HEAD
            IdField::new('id'),
            TextField::new('title'),
            TextField::new('author'),
            TextareaField::new('resume'),
            DateTimeField::new('publishAt')->renderAsNativeWidget(true),
            ImageField::new('cover')->setBasePath('uploads/images/')->setUploadDir('public/uploads/images'),
            AssociationField::new('categories'),
            AssociationField::new('users')
        ];
    }
=======
            IdField::new('id')->hideOnForm(),
            TextField::new('title'),
            TextareaField::new('resume'),
            TextField::new('author'),
            DateTimeField::new('publishAt')->renderAsNativeWidget(true)->hideOnIndex(),
            ImageField::new('cover')->setBasePath('uploads/images/')->setUploadDir('public/uploads/images/')->hideOnIndex(),
            AssociationField::new('categories')->hideOnIndex(),
            AssociationField::new('users')->hideOnIndex()
        ];
    }
   
>>>>>>> 31d8515d1b68715fb0767c03e7540be82edc0b02
}
