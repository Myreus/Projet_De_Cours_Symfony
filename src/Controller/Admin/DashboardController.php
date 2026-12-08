<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
<<<<<<< HEAD
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
=======
use Symfony\Component\HttpFoundation\Response;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
>>>>>>> 31d8515d1b68715fb0767c03e7540be82edc0b02

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
<<<<<<< HEAD
    public function __construct(
        private AdminUrlGenerator $adminUrlGenerator
    ){}

=======

    public function __construct(
        private AdminUrlGenerator $adminUrlGenerator
    ) {}
    
>>>>>>> 31d8515d1b68715fb0767c03e7540be82edc0b02
    public function index(): Response
    {
        $url = $this->adminUrlGenerator
        ->setController(CategoryCrudController::class)
        ->generateUrl();
        return $this->redirect($url);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
<<<<<<< HEAD
            ->setTitle('Symfony Cda31 26 01');
=======
            ->setTitle('Book Library');
>>>>>>> 31d8515d1b68715fb0767c03e7540be82edc0b02
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
<<<<<<< HEAD
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fas fa-list');
        yield MenuItem::linkTo(BookCrudController::class, 'Livres', 'fas fa-list');
        yield MenuItem::linkTo(CategoryCrudController::class, 'Catégories', 'fas fa-list');
=======
        yield MenuItem::linkTo(BookCrudController::class, 'Book', 'fa-solid fa-book');
        yield MenuItem::linkTo(CategoryCrudController::class, 'Category', 'fa-solid fa-tag');
        yield MenuItem::linkTo(UserCrudController::class, 'User', 'fa-regular fa-user');
>>>>>>> 31d8515d1b68715fb0767c03e7540be82edc0b02
    }
}
