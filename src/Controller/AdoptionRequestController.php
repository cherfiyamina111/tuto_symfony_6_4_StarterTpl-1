<?php

namespace App\Controller;

use App\Entity\AdoptionRequest;
use App\Entity\Animal;
use App\Form\AdoptionRequestType;
use App\Service\EmailService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdoptionRequestController extends AbstractController
{
    #[Route('/adopter/{id}', name: 'app_adoption_request')]
    public function request(Request $request, Animal $animal, EntityManagerInterface $em, EmailService $emailService): Response
    {
        $adoptionRequest = new AdoptionRequest();
        $adoptionRequest->setAnimal($animal);
        $adoptionRequest->setUser($this->getUser());

        $form = $this->createForm(AdoptionRequestType::class, $adoptionRequest);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($adoptionRequest);
            $em->flush();

            // ✅ Envoi de l'email de confirmation
            $emailService->sendAdoptionConfirmation(
                $adoptionRequest->getEmail(), 
                $animal->getNom()
            );

            // ✅ Message flash
            $this->addFlash('success', 'Merci pour votre demande ! Nous vous contacterons très bientôt. 🐾');

            // ✅ Redirection
            return $this->redirectToRoute('animal_show', ['id' => $animal->getId()]);
        }

        return $this->render('adoption-request/request.html.twig', [
            'animal' => $animal,
            'form' => $form->createView(),
        ]);
    }
}