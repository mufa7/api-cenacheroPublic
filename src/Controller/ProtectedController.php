<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

use Symfony\Component\Security\Http\Attribute\IsGranted;


class ProtectedController extends AbstractController
{
    #[Route('/api/user', name: 'api_user')]
    #[IsGranted('ROLE_USER')]
    public function user(): JsonResponse
    {
        return new JsonResponse(['message' => 'Hola usuario']);
    }

    #[Route('/api/pro', name: 'api_pro')]
    #[IsGranted('ROLE_PRO')]
    public function pro(): JsonResponse
    {
        return new JsonResponse(['message' => 'Hola usuario PRO']);
    }

    #[Route('/api/admin', name: 'api_admin')]
    #[IsGranted('ROLE_ADMIN')]
    public function admin(): JsonResponse
    {
        return new JsonResponse(['message' => 'Hola administrador']);
    }
}
