<?php

namespace App\Controller;

use App\Entity\Maquetacion;
use App\Dto\MaquetacionCreateDTO;
use App\Repository\MaquetacionRepository;
use App\Repository\CategoryRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/maquetaciones')]
final class MaquetacionController extends AbstractController
{
    public function __construct(
        private MaquetacionRepository $maquetacionRepository,
        private CategoryRepository $categoryRepository,
        private UserRepository $userRepository,
        private ValidatorInterface $validator,
        private EntityManagerInterface $em
    ) {}

    // ============================
    // 📄 Listados
    // ============================

    /**
     * Listado público de maquetaciones tipo PUBLIC
     */
    #[Route('/public', methods: ['GET'])]
    public function listPublic(): JsonResponse
    {
        $maquetaciones = $this->maquetacionRepository->findPublic();
        return $this->json($maquetaciones, 200, [], ['groups' => 'maquetacion:list']);
    }


    /**
     * Maquetación única vigente (tipo UNICA)
     */
    #[Route('/unica/actual', methods: ['GET'])]
    public function getActualUnica(): JsonResponse
    {
        $maquetacion = $this->maquetacionRepository->findActualUnica();

        if (!$maquetacion) {
            return $this->json(['error' => 'No hay maquetación vigente'], 404);
        }

        return $this->json($maquetacion, 200, [], ['groups' => 'maquetacion:detail']);
    }

    /**
     * Listado por tipo de categoría (solo usuarios PRO)
     */
    #[Route('/categoria/{type}', methods: ['GET'])]
    #[IsGranted('ROLE_PRO')]
    public function listByType(string $type): JsonResponse
    {
        $maquetaciones = $this->maquetacionRepository->findByType($type);
        return $this->json($maquetaciones, 200, [], ['groups' => 'maquetacion:list']);
    }

    /**
     * Listado completo para administradores
     */
    #[Route('/admin', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function listAllAdmin(): JsonResponse
    {
        $maquetaciones = $this->maquetacionRepository->findAllOrdered();
        return $this->json($maquetaciones, 200, [], ['groups' => 'maquetacion:admin']);
    }

    /**
     * Obtener una maquetación por ID
     */
    #[Route('/{id}', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function getById(int $id): JsonResponse
    {
        $maquetacion = $this->maquetacionRepository->find($id);

        if (!$maquetacion) {
            return $this->json(['error' => 'Maquetación no encontrada'], 404);
        }

        return $this->json($maquetacion, 200, [], ['groups' => 'maquetacion:detail']);
    }


    // ============================
    // 🛠️ Gestión
    // ============================

    /**
     * Crear nueva maquetación
     */
    #[Route('/new', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $dto = new MaquetacionCreateDTO();
        $dto->name = $data['name'] ?? '';
        $dto->description = $data['description'] ?? '';
        $dto->pdfUrl = $data['pdfUrl'] ?? '';
        $dto->type = $data['type'] ?? '';
        $dto->categoryId = $data['categoryId'] ?? null;
        $dto->validFrom = isset($data['validFrom']) ? new \DateTime($data['validFrom']) : null;
        $dto->validUntil = isset($data['validUntil']) ? new \DateTime($data['validUntil']) : null;


        $errors = $this->validator->validate($dto, null, ['create']);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        $category = $dto->categoryId ? $this->categoryRepository->find($dto->categoryId) : null;
        $user = $this->getUser();


        $maquetacion = new Maquetacion();
        $maquetacion->setName($dto->name);
        $maquetacion->setDescription($dto->description);
        $maquetacion->setPdfUrl($dto->pdfUrl);
        $maquetacion->setValidFrom($dto->validFrom);
        $maquetacion->setValidUntil($dto->validUntil);
        $maquetacion->setType($dto->type);
        $maquetacion->setCategory($category);
        $maquetacion->setUploadedBy($user);
        $maquetacion->setUploadedAt(new \DateTime());

        $this->maquetacionRepository->save($maquetacion, true);

        return $this->json($maquetacion, 201, [], ['groups' => 'maquetacion:detail']);
    }



    /**
     * Editar maquetación por ID
     */
    #[Route('/edit/{id}', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function update(int $id, Request $request): JsonResponse
    {
        $maquetacion = $this->maquetacionRepository->find($id);
        if (!$maquetacion) {
            return $this->json(['error' => 'Maquetación no encontrada'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $dto = new MaquetacionCreateDTO();
        $dto->name = $data['name'] ?? null;
        $dto->description = $data['description'] ?? null;
        $dto->pdfUrl = $data['pdfUrl'] ?? null;
        $dto->validFrom = isset($data['validFrom']) ? new \DateTime($data['validFrom']) : null;
        $dto->validUntil = isset($data['validUntil']) ? new \DateTime($data['validUntil']) : null;  
        $dto->type = $data['type'] ?? null;
        $dto->categoryId = isset($data['categoryId']) && $data['categoryId'] !== '' ? (int) $data['categoryId'] : null;

        $errors = $this->validator->validate($dto, null, ['edit']);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        if ($dto->name) {
            $maquetacion->setName($dto->name);
        }
        if ($dto->description) {
            $maquetacion->setDescription($dto->description);
        }
        if ($dto->pdfUrl) {
            $maquetacion->setPdfUrl($dto->pdfUrl);
        }
        if ($dto->validFrom) {
            $maquetacion->setValidFrom($dto->validFrom);
        }
        if ($dto->validUntil) {
            $maquetacion->setValidUntil($dto->validUntil);
        }
        if ($dto->type) {
            $maquetacion->setType($dto->type);
        }
        if ($dto->categoryId) {
            $category = $this->categoryRepository->find($dto->categoryId);
            $maquetacion->setCategory($category);
        }

        $user = $this->getUser();
        $maquetacion->setUploadedBy($user);

        $this->maquetacionRepository->save($maquetacion, true);

        return $this->json($maquetacion, 200, [], ['groups' => 'maquetacion:detail']);
    }

    /**
     * Eliminar maquetación por ID
     */
    #[Route('/delete/{id}', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(int $id): JsonResponse
    {
        $maquetacion = $this->maquetacionRepository->find($id);
        if (!$maquetacion) {
            return $this->json(['error' => 'Maquetación no encontrada'], 404);
        }

        $this->maquetacionRepository->remove($maquetacion, true);

        return $this->json(['message' => 'Maquetación eliminada correctamente']);
    }

    /**
     * Eliminar múltiples maquetaciones por array de IDs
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

        foreach ($ids as $id) {
            $maquetacion = $this->maquetacionRepository->find($id);
            if ($maquetacion) {
                $this->maquetacionRepository->remove($maquetacion, false);
            }
        }

        $this->em->flush();

        return $this->json(['message' => 'Maquetaciones eliminadas correctamente']);
    }

}
