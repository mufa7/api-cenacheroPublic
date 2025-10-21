<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;



#[Route('/api/upload')]
final class UploadController extends AbstractController
{


    #[Route('/file', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function upload(Request $request): JsonResponse
    {
        $file = $request->files->get('file');
        $context = $request->get('context');

        if (!$file || $file->getSize() > 6 * 1024 * 1024 * 1024) {
            return $this->json(['error' => 'Archivo demasiado grande. Máximo permitido: 6GB'], 413);
        }

        if (!$file || !$context) {
            return $this->json(['error' => 'Archivo o contexto faltante'], 400);
        }

        $validContexts = [
            'author' => 'authores',
            'publication_img' => 'imgs',
            'publication_video' => 'videos',
            'maquetacion' => 'maquetaciones'
        ];

        if (!array_key_exists($context, $validContexts)) {
            return $this->json(['error' => 'Contexto inválido'], 400);
        }

        $folder = $validContexts[$context];
        $uploadDir = $this->getParameter('kernel.project_dir') . "/public/uploads/$folder";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        try {
            $filename = uniqid() . '.' . $file->guessExtension();
            $file->move($uploadDir, $filename);
        } catch (\Throwable $e) {
            return $this->json([
                'error' => 'Error al mover el archivo',
                'message' => $e->getMessage()
            ], 500);
        }

        $publicUrl = $request->getSchemeAndHttpHost() . "/uploads/$folder/$filename";

        return $this->json(['url' => $publicUrl], 201);
    }


}
