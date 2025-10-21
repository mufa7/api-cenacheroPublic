<?php

namespace App\Repository;

use App\Entity\SubscriptionPlan;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SubscriptionPlan>
 */
class SubscriptionPlanRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SubscriptionPlan::class);
    }

    public function findActiveOrderedByType(): array
    {
        return $this->createQueryBuilder('p')
            ->where("p.isActive = true AND p.type <> 'TRIAL'")
            ->orderBy('p.price', 'ASC')
            ->getQuery()
            ->getResult();
    }

}
