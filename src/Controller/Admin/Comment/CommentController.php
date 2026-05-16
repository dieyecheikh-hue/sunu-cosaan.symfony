<?php

namespace App\Controller\Admin\Comment;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
final class CommentController extends AbstractController
{
    #[Route('/comments', name: 'app_admin_comments', methods: ['GET'])]
    public function index(CommentRepository $commentRepository): Response
    {
        $comments = $commentRepository->findBy([], ['createdAt' => 'DESC']);

        return $this->render('pages/admin/comments/index.html.twig', [
            'comments' => $comments,
        ]);
    }

    #[Route('/comment/{id<\d+>}/delete', name: 'app_admin_comment_delete', methods: ['POST'])]
    public function delete(Comment $comment, EntityManagerInterface $entityManager, Request $request): Response
    {
        if ($this->isCsrfTokenValid("delete-comment-{$comment->getId()}", $request->request->get('csrf_token'))) {
            $entityManager->remove($comment);
            $entityManager->flush();
            $this->addFlash('success', 'Le commentaire a bien été supprimé.');
        }

        return $this->redirectToRoute('app_admin_comments');
    }
}
