<?php

namespace App\Controller\Admin;

use App\Entity\AdoptionRequest;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RequestStack;
use Doctrine\ORM\EntityManagerInterface;

class AdoptionRequestCrudController extends AbstractCrudController
{
    public function __construct(
        private RequestStack $requestStack,
        private EntityManagerInterface $em
    ) {}

    public static function getEntityFqcn(): string
    {
        return AdoptionRequest::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            AssociationField::new('animal'),
            TextField::new('prenom'),
            TextField::new('nom'),
            EmailField::new('email'),
            TextField::new('telephone'),
            TextareaField::new('message'),
            AssociationField::new('user'),
            ChoiceField::new('statut')
                ->setChoices([
                    'En attente' => 'en_attente',
                    'Acceptée' => 'acceptee',
                    'Refusée' => 'refusee',
                ])
                ->renderAsBadges([
                    'en_attente' => 'warning',
                    'acceptee' => 'success',
                    'refusee' => 'danger',
                ]),
        ];
    }

    public function configureActions(Actions $actions): Actions
    {
        $accept = Action::new('accept', '✅ Accepter')
            ->linkToCrudAction('acceptRequest');

        $refuse = Action::new('refuse', '❌ Refuser')
            ->linkToCrudAction('refuseRequest');

        return $actions
            ->add(Crud::PAGE_INDEX, $accept)
            ->add(Crud::PAGE_INDEX, $refuse);
    }

    public function acceptRequest(AdminContext $context): RedirectResponse
    {
        $request = $context->getEntity()->getInstance();
        if ($request instanceof AdoptionRequest) {
            $request->setStatut('acceptee');
            $this->em->flush();

            $this->addFlash('success', '✅ Demande acceptée avec succès et email envoyé (simulation).');
        }

        $referer = $this->requestStack->getCurrentRequest()->headers->get('referer');
        return new RedirectResponse($referer);
    }

    public function refuseRequest(AdminContext $context): RedirectResponse
    {
        $request = $context->getEntity()->getInstance();
        if ($request instanceof AdoptionRequest) {
            $request->setStatut('refusee');
            $this->em->flush();

            $this->addFlash('danger', '❌ Demande refusée et email envoyé (simulation).');
        }

        $referer = $this->requestStack->getCurrentRequest()->headers->get('referer');
        return new RedirectResponse($referer);
    }
}