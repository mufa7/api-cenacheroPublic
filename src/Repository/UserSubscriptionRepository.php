<?php

namespace App\Repository;

use App\Entity\UserSubscription;
use App\Entity\User;
use App\Entity\SubscriptionPlan;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserSubscription>
 */
class UserSubscriptionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserSubscription::class);
    }

    // ============================
    // 📋 Listados y filtros
    // ============================

    /**
     * Devuelve todas las suscripciones activas
     */
    public function findActive(): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.status = :status')
            ->setParameter('status', UserSubscription::STATUS_ACTIVE)
            ->orderBy('s.startedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Devuelve todas las suscripciones de un usuario
     */
    public function findByUser(User $user): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.user = :user')
            ->setParameter('user', $user)
            ->orderBy('s.startedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Verifica si el usuario tiene una suscripción activa a un plan específico
     */
    public function hasActiveSubscription(User $user, SubscriptionPlan $plan): bool
    {
        $now = new \DateTimeImmutable();

        return $this->createQueryBuilder('s')
            ->where('s.user = :user')
            ->andWhere('s.plan = :plan')
            ->andWhere('s.status = :status')
            ->andWhere('s.expiresAt > :now')
            ->setParameter('user', $user)
            ->setParameter('plan', $plan)
            ->setParameter('status', UserSubscription::STATUS_ACTIVE)
            ->setParameter('now', $now)
            ->getQuery()
            ->getOneOrNullResult() !== null;
    }

    // ============================
    // 🛠️ SAVE Y REMOVE
    // ============================

    public function save(UserSubscription $subscription, bool $flush = false): void
    {
        $this->getEntityManager()->persist($subscription);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(UserSubscription $subscription, bool $flush = false): void
    {
        $this->getEntityManager()->remove($subscription);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
