<?php

namespace App\Controller\Admin\BannedEmail;

use App\Entity\BannedEmail;
use App\Form\BannedEmailType;
use App\Repository\BannedEmailRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BannedEmailController extends AbstractController
{
    #[Route('/admin/banned-emails', name: 'app_admin_banned_emails', methods: ['GET', 'POST'])]
    public function index(Request $request, BannedEmailRepository $bannedEmailRepository, EntityManagerInterface $entityManager): Response
    {
        $bannedEmail = new BannedEmail();
        $form = $this->createForm(BannedEmailType::class, $bannedEmail);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($bannedEmail);
            $entityManager->flush();
            $this->addFlash('success', 'Email bloqué avec succès.');

            return $this->redirectToRoute('app_admin_banned_emails');
        }

        return $this->render('pages/admin/bannedemails/index.html.twig', [
            'form' => $form->createView(),
            'bannedEmails' => $bannedEmailRepository->findAll(),
        ]);
    }

    #[Route('/admin/banned-emails/{id}/delete', name: 'app_admin_banned_email_delete', methods: ['POST'])]
    public function delete(BannedEmail $bannedEmail, EntityManagerInterface $entityManager, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete-banned-email-'.$bannedEmail->getId(), $request->request->get('csrf_token'))) {
            $entityManager->remove($bannedEmail);
            $entityManager->flush();
            $this->addFlash('success', 'Email débloqué avec succès.');
        }

        return $this->redirectToRoute('app_admin_banned_emails');
    }
}
