<?php

namespace App\Controller;

use App\Entity\Category;
use App\Dto\CategoryCreateDTO;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/categories')]
final class CategoryController extends AbstractController
{
    public function __construct(
        private CategoryRepository $categoryRepository,
        private ValidatorInterface $validator,
        private EntityManagerInterface $em
    ) {}

    // ============================
    // 👤 Listar publicaciones
    // ============================

    /**
     * Listado de categorías
     */
    #[Route('', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $categories = $this->categoryRepository->findAllOrdered();
        return $this->json($categories, 200, [], ['groups' => 'category:list']);
    }

    /**
     * Ver detalle de categoría por ID
     */
    #[Route('/{id}', methods: ['GET'])]
    public function detail(int $id): JsonResponse
    {
        $category = $this->categoryRepository->findById($id);
        if (!$category) {
            return $this->json(['error' => 'Categoría no encontrada'], 404);
        }

        return $this->json($category, 200, [], ['groups' => 'category:detail']);
    }

    /**
     * Buscar categorías por nombre
     */
    #[Route('/search', methods: ['GET'])]
    public function search(Request $request): JsonResponse
    {
        $name = $request->query->get('name');
        if (!$name || strlen($name) < 2) {
            return $this->json(['error' => 'Debes proporcionar al menos 2 caracteres'], 400);
        }

        $categories = $this->categoryRepository->searchByName($name);
        return $this->json($categories, 200, [], ['groups' => 'category:list']);
    }

    // ============================
    // Gestión de las categorías
    // ============================

    /**
     * Crear nueva categoría
     */
    #[Route('/new', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $dto = new CategoryCreateDTO();
        $dto->name = $data['name'] ?? '';
        $dto->slug = $data['slug'] ?? '';

        $errors = $this->validator->validate($dto, null, ['create']);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        $category = new Category();
        $category->setName($dto->name);
        $category->setSlug($dto->slug);

        $this->categoryRepository->save($category, true);

        return $this->json($category, 201, [], ['groups' => 'category:detail']);
    }

    /**
     * Editar categoría por ID
     */
    #[Route('/edit/{id}', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function update(int $id, Request $request): JsonResponse
    {
        $category = $this->categoryRepository->find($id);
        if (!$category) {
            return $this->json(['error' => 'Categoría no encontrada'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $dto = new CategoryCreateDTO();
        $dto->name = $data['name'] ?? null;
        $dto->slug = $data['slug'] ?? null;

        $errors = $this->validator->validate($dto, null, ['edit']);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        if ($dto->name) {
            $category->setName($dto->name);
        }
        if ($dto->slug) {
            $category->setSlug($dto->slug);
        }

        $this->categoryRepository->save($category, true);

        return $this->json($category, 200, [], ['groups' => 'category:detail']);
    }

    /**
     * Eliminar categoría por ID
     */
    #[Route('/delete/{id}', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(int $id): JsonResponse
    {
        $category = $this->categoryRepository->find($id);
        if (!$category) {
            return $this->json(['error' => 'Categoría no encontrada'], 404);
        }

        $this->categoryRepository->remove($category, true);

        return $this->json(['message' => 'Categoría eliminada correctamente']);
    }

    /**
     * Eliminar múltiples categorías por array de IDs
     */
    #[Route('/delete', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteMultiple(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $ids = $data['ids'] ?? [];

        if (!is_array($ids) || empty($ids)) {
            return $this->json(['error' => 'No se proporcionaron IDs válidos'], 400);
        }

        $eliminadas = [];
        $noEncontradas = [];

        foreach ($ids as $id) {
            $category = $this->categoryRepository->find($id);

            if ($category) {
                $this->categoryRepository->remove($category, false);
                $eliminadas[] = $id;
            } else {
                $noEncontradas[] = $id;
            }
        }

        $this->em->flush();

        return $this->json([
            'message' => 'Eliminación completada',
            'eliminadas' => $eliminadas,
            'no_encontradas' => $noEncontradas
        ]);
    }
}
