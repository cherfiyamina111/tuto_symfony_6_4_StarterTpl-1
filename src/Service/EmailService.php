<?php

namespace App\Service;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

class EmailService
{
    private MailerInterface $mailer;

    public function __construct(MailerInterface $mailer)
    {
        $this->mailer = $mailer;
    }

    public function sendAdoptionConfirmation(string $to, string $animalName): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('noreply@animaladopt.com', 'AnimalAdopt 🐾'))
            ->to($to)
            ->subject("Confirmation de votre demande d'adoption")
            ->htmlTemplate('emails/adoption_confirmation.html.twig')
            ->context([
                'animal_name' => $animalName,
            ]);

        $this->mailer->send($email);
    }

    // ✅ Nouveau : mail de décision
    public function sendAdoptionDecision(string $to, string $animalName, string $status): void
    {
        $statusText = $status === 'acceptee' ? 'acceptée' : 'refusée';

        $email = (new TemplatedEmail())
            ->from(new Address('noreply@animaladopt.com', 'AnimalAdopt 🐾'))
            ->to($to)
            ->subject("Mise à jour de votre demande d'adoption")
            ->htmlTemplate('emails/adoption_decision.html.twig')
            ->context([
                'animal_name' => $animalName,
                'status' => $statusText,
            ]);

        $this->mailer->send($email);
    }
}