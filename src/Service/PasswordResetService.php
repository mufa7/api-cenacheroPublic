<?php

namespace App\Service;

use App\Entity\User;
use App\Entity\PasswordResetToken;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\Uuid;

class PasswordResetService
{
    public function __construct(private EntityManagerInterface $em) {}

    public function createToken(User $user): PasswordResetToken
    {
        $token = new PasswordResetToken();
        $token->setUser($user);
        $token->setToken(Uuid::v4()->toRfc4122());
        $token->setExpiresAt((new \DateTimeImmutable())->modify('+1 hour'));

        $this->em->persist($token);
        $this->em->flush();

        return $token;
    }

    public function validateToken(string $token): ?PasswordResetToken
    {
        $repo = $this->em->getRepository(PasswordResetToken::class);
        $resetToken = $repo->findOneBy(['token' => $token, 'used' => false]);

        if (!$resetToken || $resetToken->getExpiresAt() < new \DateTimeImmutable()) {
            return null;
        }

        return $resetToken;
    }

    public function markTokenUsed(PasswordResetToken $token): void
    {
        $token->setUsed(true);
        $this->em->flush();
    }
}
