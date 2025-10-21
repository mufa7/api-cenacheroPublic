<?php

namespace App\Controller;

use App\Entity\Publication;
use App\Repository\PublicationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\Author;
use App\Dto\PublicationCreateDTO;
use App\Entity\PublicationAcademica;
use App\Entity\PublicationOpinion;
use App\Entity\PublicationArtistica;
use App\Entity\PublicationDocumental;
use App\Repository\AuthorRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\CategoryRepository;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\HttpFoundation\File\UploadedFile;

#[Route('/api/publications')]
final class PublicationController extends AbstractController
{
    public function __construct(
            private PublicationRepository $publicationRepository,
            private AuthorRepository $authorRepository,
            private CategoryRepository $categoryRepository,
            private ValidatorInterface $validator,
            private EntityManagerInterface $em
        ) {}

    // ============================
    // 👤 Listar publicaciones
    // ============================

    /**
     * Listado público de publicaciones académicas
     */
    #[Route('/academica', methods: ['GET'])]
    public function listAcademicasPublic(): JsonResponse
    {
        $publications = $this->publicationRepository->findByCategoryAndVisibility(
            'academica',
            Publication::VISIBILITY_PUBLIC
        );

        return $this->json($publications, 200, [], ['groups' => 'publication:detail']);
    }

    /**
     * Listado PRO de publicaciones académicas
     */
    #[Route('/academica/pro', methods: ['GET'])]
    #[IsGranted('ROLE_PRO')]
    public function listAcademicasPro(): JsonResponse
    {
        $publications = $this->publicationRepository->findByCategoryAndVisibility(
            'academica',
            Publication::VISIBILITY_PRIVATE
        );

        return $this->json($publications, 200, [], ['groups' => 'publication:admin']);
    }

    /**
     * Listado público de publicaciones de opinión
     */
    #[Route('/opinion', methods: ['GET'])]
    public function listOpinionPublic(): JsonResponse
    {
        $publications = $this->publicationRepository->findByCategoryAndVisibility(
            'opinion',
            Publication::VISIBILITY_PUBLIC
        );

        return $this->json($publications, 200, [], ['groups' => 'publication:list']);
    }

    /**
     * Listado PRO de publicaciones de opinión
     */
    #[Route('/opinion/pro', methods: ['GET'])]
    #[IsGranted('ROLE_PRO')]
    public function listOpinionPro(): JsonResponse
    {
        $publications = $this->publicationRepository->findByCategoryAndVisibility(
            'opinion',
            Publication::VISIBILITY_PRIVATE
        );

        return $this->json($publications, 200, [], ['groups' => 'publication:admin']);
    }

    /**
     * Listado público de publicaciones artísticas
     */
    #[Route('/artistica', methods: ['GET'])]
    public function listArtisticasPublic(): JsonResponse
    {
        $publications = $this->publicationRepository->findByCategoryAndVisibility(
            'artistica',
            Publication::VISIBILITY_PUBLIC
        );

        return $this->json($publications, 200, [], ['groups' => 'publication:list']);
    }

    /**
     * Listado PRO de publicaciones artísticas
     */
    #[Route('/artistica/pro', methods: ['GET'])]
    #[IsGranted('ROLE_PRO')]
    public function listArtisticasPro(): JsonResponse
    {
        $publications = $this->publicationRepository->findByCategoryAndVisibility(
            'artistica',
            Publication::VISIBILITY_PRIVATE
        );

        return $this->json($publications, 200, [], ['groups' => 'publication:admin']);
    }

    /**
     * Listado público de publicaciones documentales
     */
    #[Route('/documental', methods: ['GET'])]
    public function listDocumentalesPublic(): JsonResponse
    {
        $publications = $this->publicationRepository->findByCategoryAndVisibility(
            'documental',
            Publication::VISIBILITY_PUBLIC
        );

        return $this->json($publications, 200, [], ['groups' => 'publication:list']);
    }

    /**
     * Listado PRO de publicaciones documentales
     */
    #[Route('/documental/pro', methods: ['GET'])]
    #[IsGranted('ROLE_PRO')]
    public function listDocumentalesPro(): JsonResponse
    {
        $publications = $this->publicationRepository->findByCategoryAndVisibility(
            'documental',
            Publication::VISIBILITY_PRIVATE
        );

        return $this->json($publications, 200, [], ['groups' => 'publication:admin']);
    }

    /**
     * Listado completo para administradores (todas las categorías y visibilidades)
     */
    #[Route('/admin', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function listAllAdmin(): JsonResponse
    {
        $publications = $this->publicationRepository->findAllForAdmin();

        return $this->json($publications, 200, [], ['groups' => 'publication:admin']);
    }

    /**
     * Obtener una publicación por su ID
     */
    #[Route('/{id}', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function getById(int $id): JsonResponse
    {
        $publication = $this->publicationRepository->findFullById($id);

        if (!$publication) {
            return $this->json(['error' => 'Publicación no encontrada'], 404);
        }

        return $this->json($publication, 200, [], ['groups' => 'publication:admin']);
    }




    // ============================
    // Gestión de las publicaciones
    // ============================

    /**
     * Crea una nueva publicación según el tipo especificado en el campo "type".
     *
     * Campos comunes:
     * - title, slug, type, visibility, authorId, categoryId
     *
     * Campos específicos por tipo:
     * - academica: descripcionInterna, textoInicial, texto1-5, imagen1-5, videoExclusivoUrl
     * - opinion: opinionDescripcionInterna, opinionTextoInicial, opinionTexto1-3, opinionImagen1-3, opinionVideoExclusivoUrl
     * - documental: documentalDescripcionInterna, documentalTextoInicial, documentalTexto1, documentalImagen1, documentalVideoExclusivoUrl
     * - artistica: artisticaDescripcionInterna, artisticaTextoInicial, artisticaTexto1, artisticaImagen1, artisticaVideoExclusivoUrl
     *
     * Ejemplo de body para tipo "documental":
     * {
     *   "title": "La historia del ferrocarril en España",
     *   "slug": "historia-ferrocarril-espana",
     *   "type": "documental",
     *   "visibility": "public",
     *   "authorId": 3,
     *   "categoryId": 3,
     *   "documentalDescripcionInterna": "Documental sobre el desarrollo del ferrocarril desde el siglo XIX",
     *   "documentalTextoInicial": "Desde sus inicios en 1848...",
     *   "documentalTexto1": "Evolución tecnológica y social",
     *   "documentalImagen1": "https://example.com/documental1.jpg",
     *   "documentalVideoExclusivoUrl": "https://example.com/documental-video.mp4"
     * }
     */
    #[Route('/new', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function createPublication(Request $request): JsonResponse {
        $dto = new PublicationCreateDTO();

        error_log('🔍 title: ' . $dto->title);
        error_log('🔍 slug: ' . $dto->slug);
        error_log('🔍 type: ' . $dto->type);
        error_log('🔍 visibility: ' . $dto->visibility);
        error_log('🔍 authorId: ' . $dto->authorId);
        error_log('🔍 categoryId: ' . $dto->categoryId);



        // Función auxiliar para guardar archivos
        $guardarArchivo = function ($file, string $tipo): ?string {
            if (!$file instanceof UploadedFile) {
                error_log("⚠ El archivo no es una instancia de UploadedFile");
                return null;
            }

            if (!$file->isValid()) {
                error_log("⚠ El archivo no es válido");
                return null;
            }

            $nombre = uniqid() . '.' . $file->guessExtension();
            $directorio = $tipo === 'video'
                ? $this->getParameter('uploads_directory_videos')
                : $this->getParameter('uploads_directory_imgs');

            try {
                $file->move($directorio, $nombre);
            } catch (\Exception $e) {
                error_log("❌ Error al mover el archivo: " . $e->getMessage());
                return null;
            }

            $rutaFinal = '/uploads/' . ($tipo === 'video' ? 'videos/' : 'imgs/') . $nombre;
            error_log("✅ Archivo guardado en: " . $rutaFinal);
            return $rutaFinal;
        };

        // Campos generales
        $data = $request->toArray();

        $dto->title = $data['title'] ?? '';
        $dto->slug = $data['slug'] ?? '';
        $dto->type = $data['type'] ?? '';
        $dto->visibility = $data['visibility'] ?? '';
        $dto->authorId = (int) ($data['authorId'] ?? 0);
        $dto->categoryId = (int) ($data['categoryId'] ?? 0);

        // Campos específicos por tipo
        switch ($dto->type) {
            case 'academica':
                $dto->descripcionInterna = $data['descripcionInterna'] ?? '';
                $dto->textoInicial = $data['textoInicial'] ?? '';
                for ($i = 1; $i <= 5; $i++) {
                    $dto->{'texto' . $i} = $data['texto' . $i] ?? '';
                    $dto->{'imagen' . $i} = $data['imagen' . $i] ?? '';
                }
                $dto->videoExclusivoUrl = $data['videoExclusivoUrl'] ?? '';
                break;

            case 'opinion':
                $dto->opinionDescripcionInterna = $data['opinionDescripcionInterna'] ?? '';
                $dto->opinionTextoInicial = $data['opinionTextoInicial'] ?? '';
                for ($i = 1; $i <= 3; $i++) {
                    $dto->{'opinionTexto' . $i} = $data['opinionTexto' . $i] ?? '';
                    $dto->{'opinionImagen' . $i} = $data['opinionImagen' . $i] ?? '';
                }
                $dto->opinionVideoExclusivoUrl = $data['opinionVideoExclusivoUrl'] ?? '';
                break;

            case 'documental':
                $dto->documentalDescripcionInterna = $data['documentalDescripcionInterna'] ?? '';
                $dto->documentalTextoInicial = $data['documentalTextoInicial'] ?? '';
                $dto->documentalTexto1 = $data['documentalTexto1'] ?? '';
                $dto->documentalImagen1 = $data['documentalImagen1'] ?? '';
                $dto->documentalVideoExclusivoUrl = $data['documentalVideoExclusivoUrl'] ?? '';
                break;

            case 'artistica':
                $dto->artisticaDescripcionInterna = $data['artisticaDescripcionInterna'] ?? '';
                $dto->artisticaTextoInicial = $data['artisticaTextoInicial'] ?? '';
                $dto->artisticaTexto1 = $data['artisticaTexto1'] ?? '';
                $dto->artisticaImagen1 = $data['artisticaImagen1'] ?? '';
                $dto->artisticaVideoExclusivoUrl = $data['artisticaVideoExclusivoUrl'] ?? '';
                break;
        }


        // Validación contextual
        $validationGroups = match ($dto->type) {
            'academica' => ['create', 'create_academica'],
            'opinion' => ['create', 'create_opinion'],
            'documental' => ['create', 'create_documental'],
            'artistica' => ['create', 'create_artistica'],
            default => ['create'],
        };

        $errors = $this->validator->validate($dto, null, $validationGroups);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        // Buscar entidades relacionadas
        $author = $this->authorRepository->find($dto->authorId);
        if (!$author) {
            return $this->json(['error' => 'Autor no encontrado'], 404);
        }

        $category = $this->categoryRepository->find($dto->categoryId);
        if (!$category) {
            return $this->json(['error' => 'Categoría no encontrada'], 404);
        }

        // Verificar slug único
        $existing = $this->publicationRepository->findOneBy(['slug' => $dto->slug]);
        if ($existing) {
            return $this->json(['error' => 'Ya existe una publicación con ese slug'], 409);
        }

        // Instanciar clase hija
        $publication = match ($dto->type) {
            'academica' => new PublicationAcademica(),
            'opinion' => new PublicationOpinion(),
            'documental' => new PublicationDocumental(),
            'artistica' => new PublicationArtistica(),
            default => throw new \InvalidArgumentException('Tipo de publicación inválido'),
        };

        // Campos comunes
        $publication->setTitle($dto->title);
        $publication->setSlug($dto->slug);
        $publication->setVisibility($dto->visibility);
        $publication->setAuthor($author);
        $publication->setCategory($category);
        $publication->setCreatedAt(new \DateTimeImmutable());
        $publication->setUpdatedAt(new \DateTimeImmutable());

        // Campos específicos
        if ($publication instanceof PublicationAcademica) {
            $publication->setDescripcionInterna($dto->descripcionInterna);
            $publication->setTextoInicial($dto->textoInicial);
            for ($i = 1; $i <= 5; $i++) {
                $publication->{'setTexto' . $i}($dto->{'texto' . $i});
                $publication->{'setImagen' . $i}($dto->{'imagen' . $i});
            }
            $publication->setVideoExclusivoUrl($dto->videoExclusivoUrl);
        }

        if ($publication instanceof PublicationOpinion) {
            $publication->setDescripcionInterna($dto->opinionDescripcionInterna);
            $publication->setTextoInicial($dto->opinionTextoInicial);
            for ($i = 1; $i <= 3; $i++) {
                $publication->{'setTexto' . $i}($dto->{'opinionTexto' . $i});
                $publication->{'setImagen' . $i}($dto->{'opinionImagen' . $i});
            }
            $publication->setVideoExclusivoUrl($dto->opinionVideoExclusivoUrl);
        }

        if ($publication instanceof PublicationDocumental) {
            $publication->setDescripcionInterna($dto->documentalDescripcionInterna);
            $publication->setTextoInicial($dto->documentalTextoInicial);
            $publication->setTexto1($dto->documentalTexto1);
            $publication->setImagen1($dto->documentalImagen1);
            $publication->setVideoExclusivoUrl($dto->documentalVideoExclusivoUrl);
        }

        if ($publication instanceof PublicationArtistica) {
            $publication->setDescripcionInterna($dto->artisticaDescripcionInterna);
            $publication->setTextoInicial($dto->artisticaTextoInicial);
            $publication->setTexto1($dto->artisticaTexto1);
            $publication->setImagen1($dto->artisticaImagen1);
            $publication->setVideoExclusivoUrl($dto->artisticaVideoExclusivoUrl);
        }

        // Guardar y responder
        $this->publicationRepository->save($publication, true);

        return $this->json($publication, 201, [], ['groups' => 'publication:detail']);
    }



    /**
     * Edita una publicación existente según su tipo.
     *
     * Solo se actualizan los campos editables. Autor y categoría no se modifican.
     */
    #[Route('/edit/{id}', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function editPublication(int $id, Request $request): JsonResponse
    {
        $publication = $this->publicationRepository->find($id);
        if (!$publication) {
            return $this->json(['error' => 'Publicación no encontrada'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $dto = new PublicationCreateDTO();

        // Campos generales
        $dto->title = $data['title'] ?? '';
        $dto->slug = $data['slug'] ?? '';
        $dto->type = $data['type'] ?? '';
        $dto->visibility = $data['visibility'] ?? '';
        $dto->authorId = $publication->getAuthor()->getId(); // no se edita
        $dto->categoryId = $publication->getCategory()->getId(); // no se edita

        // Campos específicos por tipo
        switch ($dto->type) {
            case 'academica':
                $dto->descripcionInterna = $data['descripcionInterna'] ?? '';
                $dto->textoInicial = $data['textoInicial'] ?? '';
                $dto->texto1 = $data['texto1'] ?? '';
                $dto->texto2 = $data['texto2'] ?? '';
                $dto->texto3 = $data['texto3'] ?? '';
                $dto->texto4 = $data['texto4'] ?? '';
                $dto->texto5 = $data['texto5'] ?? '';
                $dto->imagen1 = $data['imagen1'] ?? '';
                $dto->imagen2 = $data['imagen2'] ?? '';
                $dto->imagen3 = $data['imagen3'] ?? '';
                $dto->imagen4 = $data['imagen4'] ?? '';
                $dto->imagen5 = $data['imagen5'] ?? '';
                $dto->videoExclusivoUrl = $data['videoExclusivoUrl'] ?? '';
                break;

            case 'opinion':
                $dto->opinionDescripcionInterna = $data['opinionDescripcionInterna'] ?? '';
                $dto->opinionTextoInicial = $data['opinionTextoInicial'] ?? '';
                $dto->opinionTexto1 = $data['opinionTexto1'] ?? '';
                $dto->opinionTexto2 = $data['opinionTexto2'] ?? '';
                $dto->opinionTexto3 = $data['opinionTexto3'] ?? '';
                $dto->opinionImagen1 = $data['opinionImagen1'] ?? '';
                $dto->opinionImagen2 = $data['opinionImagen2'] ?? '';
                $dto->opinionImagen3 = $data['opinionImagen3'] ?? '';
                $dto->opinionVideoExclusivoUrl = $data['opinionVideoExclusivoUrl'] ?? '';
                break;

            case 'documental':
                $dto->documentalDescripcionInterna = $data['documentalDescripcionInterna'] ?? '';
                $dto->documentalTextoInicial = $data['documentalTextoInicial'] ?? '';
                $dto->documentalTexto1 = $data['documentalTexto1'] ?? '';
                $dto->documentalImagen1 = $data['documentalImagen1'] ?? '';
                $dto->documentalVideoExclusivoUrl = $data['documentalVideoExclusivoUrl'] ?? '';
                break;

            case 'artistica':
                $dto->artisticaDescripcionInterna = $data['artisticaDescripcionInterna'] ?? '';
                $dto->artisticaTextoInicial = $data['artisticaTextoInicial'] ?? '';
                $dto->artisticaTexto1 = $data['artisticaTexto1'] ?? '';
                $dto->artisticaImagen1 = $data['artisticaImagen1'] ?? '';
                $dto->artisticaVideoExclusivoUrl = $data['artisticaVideoExclusivoUrl'] ?? '';
                break;
        }

        // Validación contextual
        $validationGroups = match ($dto->type) {
            'academica' => ['edit', 'edit_academica'],
            'opinion' => ['edit', 'edit_opinion'],
            'documental' => ['edit', 'edit_documental'],
            'artistica' => ['edit', 'edit_artistica'],
            default => ['edit'],
        };

        $errors = $this->validator->validate($dto, null, $validationGroups);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        // Actualizar campos comunes
        $publication->setTitle($dto->title);
        $publication->setSlug($dto->slug);
        $publication->setVisibility($dto->visibility);
        $publication->setUpdatedAt(new \DateTimeImmutable());

        // Actualizar campos específicos
        if ($publication instanceof PublicationAcademica) {
            $publication->setDescripcionInterna($dto->descripcionInterna);
            $publication->setTextoInicial($dto->textoInicial);
            $publication->setTexto1($dto->texto1);
            $publication->setTexto2($dto->texto2);
            $publication->setTexto3($dto->texto3);
            $publication->setTexto4($dto->texto4);
            $publication->setTexto5($dto->texto5);
            $publication->setImagen1($dto->imagen1);
            $publication->setImagen2($dto->imagen2);
            $publication->setImagen3($dto->imagen3);
            $publication->setImagen4($dto->imagen4);
            $publication->setImagen5($dto->imagen5);
            $publication->setVideoExclusivoUrl($dto->videoExclusivoUrl);
        }

        if ($publication instanceof PublicationOpinion) {
            $publication->setDescripcionInterna($dto->opinionDescripcionInterna);
            $publication->setTextoInicial($dto->opinionTextoInicial);
            $publication->setTexto1($dto->opinionTexto1);
            $publication->setTexto2($dto->opinionTexto2);
            $publication->setTexto3($dto->opinionTexto3);
            $publication->setImagen1($dto->opinionImagen1);
            $publication->setImagen2($dto->opinionImagen2);
            $publication->setImagen3($dto->opinionImagen3);
            $publication->setVideoExclusivoUrl($dto->opinionVideoExclusivoUrl);
        }

        if ($publication instanceof PublicationDocumental) {
            $publication->setDescripcionInterna($dto->documentalDescripcionInterna);
            $publication->setTextoInicial($dto->documentalTextoInicial);
            $publication->setTexto1($dto->documentalTexto1);
            $publication->setImagen1($dto->documentalImagen1);
            $publication->setVideoExclusivoUrl($dto->documentalVideoExclusivoUrl);
        }

        if ($publication instanceof PublicationArtistica) {
            $publication->setDescripcionInterna($dto->artisticaDescripcionInterna);
            $publication->setTextoInicial($dto->artisticaTextoInicial);
            $publication->setTexto1($dto->artisticaTexto1);
            $publication->setImagen1($dto->artisticaImagen1);
            $publication->setVideoExclusivoUrl($dto->artisticaVideoExclusivoUrl);
        }

        $existing = $this->publicationRepository->findOneBy(['slug' => $dto->slug]);
        if ($existing && $existing->getId() !== $publication->getId()) {
            return $this->json(['error' => 'Ya existe una publicación con ese slug'], 409);
        }

        $this->publicationRepository->save($publication, true);

        return $this->json($publication, 200, [], ['groups' => 'publication:detail']);
    }

    /**
     * Elimina múltiples publicaciones por sus IDs.
     */
    #[Route('/delete', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteMultiple(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $ids = $data['ids'] ?? [];

        if (!is_array($ids) || empty($ids)) {
            return $this->json(['error' => 'Lista de IDs vacía o inválida'], 400);
        }

        foreach ($ids as $id) {
            $publication = $this->publicationRepository->find($id);
            if ($publication) {
                $this->publicationRepository->remove($publication);
            }
        }

        $this->em->flush();

        return $this->json([
            'message' => 'Publicaciones eliminadas correctamente',
            'eliminadas' => count($ids)
        ]);
    }


    /**
     * Elimina una publicación por ID.
     */
    #[Route('/delete/{id}', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deletePublication(int $id): JsonResponse
    {
        $publication = $this->publicationRepository->find($id);
        if (!$publication) {
            return $this->json(['error' => 'Publicación no encontrada'], 404);
        }

        $payload = [
            'title' => $publication->getTitle(),
            'slug' => $publication->getSlug(),
            'visibility' => $publication->getVisibility(),
        ];

        $this->publicationRepository->remove($publication, true);

        return $this->json([
            'message' => 'Publicación eliminada correctamente',
            'publication' => $payload,
        ], 200);
    }

}
