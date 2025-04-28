<?php

namespace App\Controller\Admin;

use App\Entity\Animal;
use App\Entity\User;
use App\Entity\AdoptionRequest;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractDashboardController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        $pendingRequests = $this->entityManager
            ->getRepository(AdoptionRequest::class)
            ->count(['statut' => 'en_attente']);

        if ($pendingRequests > 0) {
            $this->addFlash('info', "$pendingRequests demande(s) d’adoption en attente de validation.");
        }

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(AdoptionRequestCrudController::class)->generateUrl());
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('AnimalAdopt Admin');
    }

    public function configureMenuItems(): iterable
    {
        return [
            MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home'),

            MenuItem::section('Gestion'),
            MenuItem::linkToCrud('Utilisateurs', 'fas fa-users', User::class),
            MenuItem::linkToCrud('Animaux', 'fas fa-dog', Animal::class),
            MenuItem::linkToCrud('Demandes d’adoption', 'fas fa-envelope', AdoptionRequest::class),

            MenuItem::section('Retour'),
            MenuItem::linkToRoute('Retour au site', 'fas fa-arrow-left', 'app_home'),
        ];
    }
}