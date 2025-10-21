<?php

namespace App\Service;

use App\Entity\RefreshToken;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use App\Entity\User;

class RefreshTokenManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private JWTTokenManagerInterface $jwtManager
    ) {}

    public function createAccessToken(User $user): string
    {
        return $this->jwtManager->create($user);
    }

    public function createRefreshToken(User $user): RefreshToken
    {
        $token = bin2hex(random_bytes(64));

        $refreshToken = new RefreshToken();
        $refreshToken->setToken($token); // campo varchar(128)
        $refreshToken->setUsername($user->getEmail()); // campo varchar(255)
        $refreshToken->setExpiresAt(new \DateTimeImmutable('+30 days'));// campo datetime

        return $refreshToken;
    }

    public function validate(string $token): ?string
    {
        $repo = $this->em->getRepository(RefreshToken::class);
        $refreshToken = $repo->findOneBy(['token' => $token]);

        if (!$refreshToken || $refreshToken->getExpiresAt() < new \DateTimeImmutable()) {
            return null;
        }

        $username = $refreshToken->getUsername();

        // Eliminar el token usado
        $this->em->remove($refreshToken);
        $this->em->flush();

        return $username;
    }

    public function invalidate(string $token): void
    {
        $repo = $this->em->getRepository(RefreshToken::class);
        $refreshToken = $repo->findOneBy(['token' => $token]);

        if ($refreshToken) {
            $this->em->remove($refreshToken);
            $this->em->flush();
        }
    }

    public function invalidateAll(string $email): void
    {
        $repo = $this->em->getRepository(RefreshToken::class);
        $tokens = $repo->findBy(['username' => $email]);

        foreach ($tokens as $token) {
            $this->em->remove($token);
        }

        $this->em->flush();
    }


    public function refreshTokens(string $token): ?array
    {
        $email = $this->validate($token);
        if (!$email) {
            return null;
        }

        $user = $this->em->getRepository(User::class)->findOneBy(['email' => $email]);
        if (!$user) {
            return null;
        }

        $newRefreshToken = $this->createRefreshToken($user);
        $this->em->persist($newRefreshToken);
        $this->em->flush();

        return [
            'access_token' => $this->createAccessToken($user),
            'refresh_token' => $newRefreshToken->getToken(),
            'expires_in' => 3600
        ];
    }

    public function purgeExpired(): void
    {
        $repo = $this->em->getRepository(RefreshToken::class);
        $expiredTokens = $repo->createQueryBuilder('r')
            ->where('r.expiresAt < :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->getQuery()
            ->getResult();

        foreach ($expiredTokens as $token) {
            $this->em->remove($token);
        }

        $this->em->flush();
    }
}
