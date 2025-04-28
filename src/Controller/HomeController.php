<?php

namespace App\Controller;

use App\Repository\AnimalRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(AnimalRepository $animalRepository, Request $request): Response
    {
        $search = $request->query->get('search');

        if ($search) {
            $animaux = $animalRepository->createQueryBuilder('a')
                ->where('a.nom LIKE :search OR a.espece LIKE :search OR a.race LIKE :search')
                ->setParameter('search', '%' . $search . '%')
                ->getQuery()
                ->getResult();
        } else {
            $animaux = $animalRepository->findAll();
        }

        return $this->render('home/index.html.twig', [
            'animaux' => $animaux,
            'search' => $search
        ]);
    }
}