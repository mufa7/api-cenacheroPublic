<?php

namespace App\Controller;

use App\Service\RefreshTokenManager;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class TokenController
{
    /**
     * Renueva el JWT usando un refresh token válido.
     */
    #[Route('/api/token/refresh', name: 'token_refresh', methods: ['POST'])]
    public function refresh(
        Request $request,
        RefreshTokenManager $refreshManager,
        JWTTokenManagerInterface $jwtManager,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        $token = $data['refresh_token'] ?? null;

        if (!$token || !is_string($token)) {
            return new JsonResponse(['error' => 'Missing or invalid refresh token'], 400);
        }

        $tokens = $refreshManager->refreshTokens($token);

        if (!$tokens) {
            return new JsonResponse(['error' => 'Invalid or expired refresh token'], 401);
        }

        return new JsonResponse($tokens);
    }
}
