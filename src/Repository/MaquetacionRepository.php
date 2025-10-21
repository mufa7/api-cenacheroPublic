<?php

namespace App\Repository;

use App\Entity\Maquetacion;
use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Maquetacion>
 */
class MaquetacionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Maquetacion::class);
    }

    // ============================
    // 📋 Listados y filtros
    // ============================

    /**
     * Listado público de maquetaciones tipo PUBLIC
     */
    public function findPublic(): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.type = :type')
            ->setParameter('type', Maquetacion::TYPE_PUBLIC)
            ->orderBy('m.uploadedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Listado por tipo de categoría (solo para usuarios PRO)
     */
    public function findByType(string $type): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.type = :type')
            ->setParameter('type', $type)
            ->orderBy('m.uploadedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Listado completo para administradores
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('m')
            ->orderBy('m.uploadedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Buscar por nombre parcial
     */
    public function searchByName(string $name): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('LOWER(m.name) LIKE :name')
            ->setParameter('name', '%' . strtolower($name) . '%')
            ->orderBy('m.uploadedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Buscar por ID
     */
    public function findById(int $id): ?Maquetacion
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Devuelve la maquetación única vigente para una fecha concreta
     */
    public function findActualUnica(): ?Maquetacion
    {
        $today = new \DateTime();

        return $this->createQueryBuilder('m')
            ->where('m.type = :type')
            ->andWhere('m.validFrom <= :today')
            ->andWhere('m.validUntil >= :today')
            ->setParameter('type', 'UNICA')
            ->setParameter('today', $today)
            ->orderBy('m.validFrom', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    // ============================
    // 🛠️ SAVE Y REMOVE
    // ============================

    public function save(Maquetacion $maquetacion, bool $flush = false): void
    {
        $this->getEntityManager()->persist($maquetacion);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Maquetacion $maquetacion, bool $flush = false): void
    {
        $this->getEntityManager()->remove($maquetacion);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
