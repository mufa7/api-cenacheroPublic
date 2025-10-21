<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Publication;
use App\Dto\CommentCreateDTO;
use App\Repository\CommentRepository;
use App\Repository\PublicationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/comments')]
#[IsGranted('ROLE_USER')]
final class CommentController extends AbstractController
{
    public function __construct(
        private CommentRepository $commentRepository,
        private PublicationRepository $publicationRepository,
        private ValidatorInterface $validator,
        private EntityManagerInterface $em
    ) {}

    // ============================
    // 💬 Listar comentarios
    // ============================

    /**
     * Listado de comentarios por publicación
     */
    #[Route('/publication/{id}', methods: ['GET'])]
    public function listByPublication(int $id): JsonResponse
    {
        $publication = $this->publicationRepository->find($id);
        if (!$publication) {
            return $this->json(['error' => 'Publicación no encontrada'], 404);
        }

        $comments = $this->commentRepository->findByPublication($publication);
        return $this->json($comments, 200, [], ['groups' => 'comment:detail']);
    }

        /**
     * Listado de comentarios hechos por un usuario
     */
    #[Route('/user/{id}', methods: ['GET'])]
    public function listByUser(int $id): JsonResponse
    {
        $user = $this->em->getRepository(User::class)->find($id);
        if (!$user) {
            return $this->json(['error' => 'Usuario no encontrado'], 404);
        }

        $comments = $this->commentRepository->findByUser($user);
        return $this->json($comments, 200, [], ['groups' => 'comment:list']);
    }

    /**
     * Listado de comentarios del usuario autenticado
     */
    #[Route('/me', methods: ['GET'])]
    public function listMine(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Usuario no autenticado'], 401);
        }

        $comments = $this->commentRepository->findByUser($user);
        return $this->json($comments, 200, [], ['groups' => 'comment:list']);
    }

    /**
     * Ver detalle de un comentario
     */
    #[Route('/{id}', methods: ['GET'])]
    public function detail(int $id): JsonResponse
    {
        $comment = $this->commentRepository->findById($id);
        if (!$comment) {
            return $this->json(['error' => 'Comentario no encontrado'], 404);
        }

        return $this->json($comment, 200, [], ['groups' => 'comment:detail']);
    }

    // ============================
    // ✍️ Gestión de comentarios
    // ============================

    /**
     * Crear nuevo comentario
     */
    #[Route('/new', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $dto = new CommentCreateDTO();
        $dto->content = $data['content'] ?? '';
        $dto->publicationId = $data['publicationId'] ?? 0;

        $errors = $this->validator->validate($dto, null, ['create']);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        $publication = $this->publicationRepository->find($dto->publicationId);
        if (!$publication) {
            return $this->json(['error' => 'Publicación no encontrada'], 404);
        }

        $comment = new Comment();
        $comment->setContent($dto->content);
        $comment->setPublication($publication);
        $comment->setUser($this->getUser());

        $this->commentRepository->save($comment, true);

        return $this->json($comment, 201, [], ['groups' => 'comment:detail']);
    }

    /**
     * Editar comentario por ID
     */
    #[Route('/edit/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $comment = $this->commentRepository->find($id);
        if (!$comment) {
            return $this->json(['error' => 'Comentario no encontrado'], 404);
        }

        if ($comment->getUser() !== $this->getUser()) {
            return $this->json(['error' => 'No tienes permiso para editar este comentario'], 403);
        }

        $data = json_decode($request->getContent(), true);
        $dto = new CommentCreateDTO();
        $dto->content = $data['content'] ?? '';

        $errors = $this->validator->validate($dto, null, ['edit']);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        $comment->setContent($dto->content);
        $this->commentRepository->save($comment, true);

        return $this->json($comment, 200, [], ['groups' => 'comment:detail']);
    }

    /**
     * Eliminar comentario por ID
     */
    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $comment = $this->commentRepository->find($id);
        if (!$comment) {
            return $this->json(['error' => 'Comentario no encontrado'], 404);
        }

        if ($comment->getUser() !== $this->getUser()) {
            return $this->json(['error' => 'No tienes permiso para eliminar este comentario'], 403);
        }

        $this->commentRepository->remove($comment, true);

        return $this->json(['message' => 'Comentario eliminado correctamente']);
    }

    /**
     * Eliminar comentario propio por ID
     */
    #[Route('/me/delete/{id}', methods: ['DELETE'])]
    public function deleteMine(int $id): JsonResponse
    {
        $comment = $this->commentRepository->find($id);
        if (!$comment) {
            return $this->json(['error' => 'Comentario no encontrado'], 404);
        }

        if ($comment->getUser() !== $this->getUser()) {
            return $this->json(['error' => 'No tienes permiso para eliminar este comentario'], 403);
        }

        $this->commentRepository->remove($comment, true);

        return $this->json(['message' => 'Comentario eliminado correctamente']);
    }
}
