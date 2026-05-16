<?php

namespace App\Controller\Admin\Userlist;

use App\Entity\BannedEmail;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminUserController extends AbstractController
{
    #[Route('/admin/userlist', name: 'app_admin_userlist')]
    public function index(UserRepository $userRepository): Response
    {
        $users = $userRepository->findAll();

        return $this->render('pages/admin/userlist/index.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/admin/user/{id<\d+>}/ban', name: 'app_admin_user_ban', methods: ['POST'])]
    public function ban(User $user, EntityManagerInterface $entityManager, Request $request): Response
    {
        if ($this->isCsrfTokenValid("ban-user-{$user->getId()}", $request->request->get('csrf_token'))) {
            $user->setIsBanned(true);

            $bannedEmail = new BannedEmail();
            $bannedEmail->setEmail($user->getEmail());
            $entityManager->persist($bannedEmail);

            $entityManager->flush();
            $this->addFlash('success', "L'utilisateur a bien été banni.");
        }

        return $this->redirectToRoute('app_admin_userlist');
    }

    #[Route('/admin/user/{id<\d+>}/unban', name: 'app_admin_user_unban', methods: ['POST'])]
    public function unban(User $user, EntityManagerInterface $entityManager, Request $request): Response
    {
        if ($this->isCsrfTokenValid("unban-user-{$user->getId()}", $request->request->get('csrf_token'))) {
            $user->setIsBanned(false);

            $bannedEmail = $entityManager->getRepository(BannedEmail::class)->findOneBy([
                'email' => $user->getEmail(),
            ]);

            if ($bannedEmail) {
                $entityManager->remove($bannedEmail);
            }

            $entityManager->flush();
            $this->addFlash('success', "L'utilisateur a bien été débanni.");
        }

        return $this->redirectToRoute('app_admin_userlist');
    }
}
