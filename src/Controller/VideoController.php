<?php

namespace App\Controller;

use App\Entity\Video;
use App\Dto\VideoCreateDTO;
use App\Repository\VideoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/videos')]
final class VideoController extends AbstractController
{
    public function __construct(
        private VideoRepository $videoRepository,
        private ValidatorInterface $validator,
        private EntityManagerInterface $em
    ) {}

    // ============================
    // 🎥 Listado y detalle
    // ============================

    /**
     * Listado público de videos
     */
    #[Route('', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $videos = $this->videoRepository->findAllOrdered();
        return $this->json($videos, 200, [], ['groups' => 'video:list']);
    }

    /**
     * Buscar videos por título
     */
    #[Route('/search', methods: ['GET'])]
    public function search(Request $request): JsonResponse
    {
        $title = $request->query->get('title');
        if (!$title || strlen($title) < 2) {
            return $this->json(['error' => 'Debes proporcionar al menos 2 caracteres'], 400);
        }

        $videos = $this->videoRepository->searchByTitle($title);
        return $this->json($videos, 200, [], ['groups' => 'video:list']);
    }

    /**
     * Ver detalle de un video
     */
    #[Route('/{id}', methods: ['GET'])]
    public function detail(int $id): JsonResponse
    {
        $video = $this->videoRepository->findById($id);
        if (!$video) {
            return $this->json(['error' => 'Video no encontrado'], 404);
        }

        return $this->json($video, 200, [], ['groups' => 'video:detail']);
    }

    // ============================
    // 🛠️ Gestión de videos
    // ============================

    /**
     * Crear nuevo video
     */
    #[Route('/new', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $dto = new VideoCreateDTO();
        $dto->title = $data['title'] ?? '';
        $dto->youtubeUrl = $data['youtubeUrl'] ?? '';
        $dto->description = $data['description'] ?? null;

        $errors = $this->validator->validate($dto, null, ['create']);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        $video = new Video();
        $video->setTitle($dto->title);
        $video->setYoutubeUrl($dto->youtubeUrl);
        $video->setDescription($dto->description);
        $video->setCreatedAt(new \DateTimeImmutable());

        $this->videoRepository->save($video, true);

        return $this->json($video, 201, [], ['groups' => 'video:detail']);
    }

    /**
     * Editar video por ID
     */
    #[Route('/edit/{id}', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function update(int $id, Request $request): JsonResponse
    {
        $video = $this->videoRepository->find($id);
        if (!$video) {
            return $this->json(['error' => 'Video no encontrado'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $dto = new VideoCreateDTO();
        $dto->title = $data['title'] ?? null;
        $dto->youtubeUrl = $data['youtubeUrl'] ?? null;
        $dto->description = $data['description'] ?? null;

        $errors = $this->validator->validate($dto, null, ['edit']);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        if ($dto->title) {
            $video->setTitle($dto->title);
        }
        if ($dto->youtubeUrl) {
            $video->setYoutubeUrl($dto->youtubeUrl);
        }
        if ($dto->description) {
            $video->setDescription($dto->description);
        }

        $this->videoRepository->save($video, true);

        return $this->json($video, 200, [], ['groups' => 'video:detail']);
    }

    /**
     * Eliminar video por ID
     */
    #[Route('/delete/{id}', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(int $id): JsonResponse
    {
        $video = $this->videoRepository->find($id);
        if (!$video) {
            return $this->json(['error' => 'Video no encontrado'], 404);
        }

        $this->videoRepository->remove($video, true);

        return $this->json(['message' => 'Video eliminado correctamente']);
    }
}
