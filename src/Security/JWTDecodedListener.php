<?php

namespace App\Security;

use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTDecodedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use App\Repository\UserRepository;

class JWTDecodedListener implements EventSubscriberInterface
{
    public function __construct(private UserRepository $userRepository) {}

    public static function getSubscribedEvents(): array
    {
        return [
            JWTDecodedEvent::class => 'onJWTDecoded',
        ];
    }

    public function onJWTDecoded(JWTDecodedEvent $event): void
    {
        $payload = $event->getPayload();
        $email = $payload['email'] ?? null;
        $tokenVersion = $payload['tokenVersion'] ?? null;

        if (!$email || !$tokenVersion) {
            $event->markAsInvalid();
            return;
        }

        $user = $this->userRepository->findOneBy(['email' => $email]);

        if (!$user || $user->getTokenVersion() !== $tokenVersion || !$user->isActive()) {
            $event->markAsInvalid();
        }
    }
}
