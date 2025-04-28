<?php

namespace App\Controller;

use App\Entity\Tuto;
use Doctrine\ORM\EntityManagerInterface; 
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TutoController extends AbstractController
{
    #[Route('/tuto/{id}', name: 'app_tuto')]
    public function showTuto(EntityManagerInterface $entityManager, int $id): Response
    {
        $product = $entityManager->getRepository(Tuto::class)->find($id);
        
        if (!$product){
            throw $this->createNotFoundException('No product found for id ' . $id);
        }

        return $this->render('tuto/index.html.twig', [
            'controller_name' => 'TutoController',
            'name' => $product->getName(),
            'tuto' => $product,
        ]);
    }

    #[Route('/add-tuto', name: 'create_tuto')]
    public function createTuto(EntityManagerInterface $entityManager): Response
    {
        $product = new Tuto();
        $product->setName('Unity');
        $product->setSlug('tuto-unity');
        $product->setSubtitle('Lorem ipsum dolor site amet.');
        $product->setDescription('Lorem ipsum dolor site amet.');
        $product->setText('Contenu du tuto ici...');
        $product->setImage('unity.png');

        $entityManager->persist($product);
        $entityManager->flush();

        return new Response('Saved new tuto with id ' . $product->getId());
    }

    #[Route('/list-tutos', name: 'list_tutos')]
    public function showAll(EntityManagerInterface $entityManager): Response
    {
        $tutos = $entityManager->getRepository(Tuto::class)->findAll();

        return $this->render('tuto/list.html.twig', [
            'tutos' => $tutos,
        ]);
    }
}
