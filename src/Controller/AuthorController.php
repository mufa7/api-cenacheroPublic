<?php

namespace App\Controller;

use App\Entity\Author;
use App\Dto\AuthorCreateDTO;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/authors')]
final class AuthorController extends AbstractController
{
    public function __construct(
        private AuthorRepository $authorRepository,
        private ValidatorInterface $validator,
        private EntityManagerInterface $em
    ) {}

    // ============================
    // 👤 Listar autores
    // ============================

    /**
     * Listado de autores
     */
    #[Route('', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $authors = $this->authorRepository->findAllActive();
        return $this->json($authors, 200, [], ['groups' => 'author:list']);
    }

    /**
     * Ver perfil completo de un autor por ID
     */
    #[Route('/{id}', methods: ['GET'])]
    public function detail(int $id): JsonResponse
    {
        $author = $this->authorRepository->findActiveById($id);

        if (!$author) {
            return $this->json(['error' => 'Autor no encontrado'], 404);
        }

        return $this->json($author, 200, [], ['groups' => 'author:detail']);
    }

    /**
     * Buscar autores por nombre (búsqueda parcial)
     */
    #[Route('/search', methods: ['GET'])]
    public function searchByName(Request $request): JsonResponse
    {
        $name = $request->query->get('name');

        if (!$name || strlen($name) < 2) {
            return $this->json(['error' => 'Debes proporcionar al menos 2 caracteres para buscar'], 400);
        }

        $authors = $this->authorRepository->searchByName($name);

        return $this->json($authors, 200, [], ['groups' => 'author:list']);
    }

    // ============================
    // Gestion autores
    // ============================

    /**
     * Crear nuevo autor
     */
    #[Route('/new', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $dto = new AuthorCreateDTO();
        $dto->name = $data['name'] ?? '';
        $dto->description = $data['description'] ?? null;
        $dto->photo_url = $data['photo_url'] ?? null;

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        $author = new Author();
        $author->setName($dto->name);
        $author->setDescription($dto->description);
        $author->setphotoUrl($dto->photo_url);
        $author->setCreatedAt(new \DateTime());

        $this->authorRepository->save($author, true);

        return $this->json($author, 201, [], ['groups' => 'author:detail']);
    }

    /**
     * Editar autor por ID
     */
    #[Route('/edit/{id}', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function update(int $id, Request $request): JsonResponse
    {
        $author = $this->authorRepository->find($id);
        if (!$author) {
            return $this->json(['error' => 'Autor no encontrado'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $dto = new AuthorCreateDTO();
        $dto->name = $data['name'] ?? null;
        $dto->description = $data['description'] ?? null;
        $dto->photo_url = $data['photo_url'] ?? null;

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        if ($dto->name) {
            $author->setName($dto->name);
        }
        if ($dto->description) {
            $author->setDescription($dto->description);
        }
        if ($dto->photo_url) {
            $author->setphotoUrl($dto->photo_url);
        }

        $this->authorRepository->save($author, true);

        return $this->json($author, 200, [], ['groups' => 'author:detail']);
    }

    /**
     * Eliminar autor por ID
     */
    #[Route('/delete/{id}', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(int $id): JsonResponse
    {
        $author = $this->authorRepository->find($id);

        if (!$author) {
            return $this->json(['error' => 'Autor no encontrado'], 404);
        }

        $this->authorRepository->remove($author, true);

        return $this->json(['message' => 'Autor eliminado']);
    }
    
    #[Route('/delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteMultiple(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $ids = $data['ids'] ?? [];

        if (!is_array($ids) || empty($ids)) {
            return $this->json(['error' => 'No se proporcionaron IDs válidos'], 400);
        }

        $eliminados = [];
        $noEncontrados = [];

        foreach ($ids as $id) {
            $author = $this->authorRepository->find($id);

            if ($author) {
                $this->authorRepository->remove($author, false);
                $eliminados[] = $id;
            } else {
                $noEncontrados[] = $id;
            }
        }

        $this->em->flush();

        return $this->json([
            'message' => 'Proceso de eliminación completado',
            'eliminados' => $eliminados,
            'no_encontrados' => $noEncontrados
        ]);
    }

}