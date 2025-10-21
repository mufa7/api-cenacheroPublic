<?php

namespace App\Repository;

use App\Entity\Video;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Video>
 */
class VideoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Video::class);
    }

    // ============================
    // 📋 Listados y filtros
    // ============================

    /**
     * Devuelve todos los videos ordenados por fecha de creación (más recientes primero)
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('v')
            ->orderBy('v.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Devuelve un video por ID
     */
    public function findById(int $id): ?Video
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Búsqueda por título parcial (opcional para frontend)
     */
    public function searchByTitle(string $title): array
    {
        return $this->createQueryBuilder('v')
            ->andWhere('LOWER(v.title) LIKE :title')
            ->setParameter('title', '%' . strtolower($title) . '%')
            ->orderBy('v.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // ============================
    // 🛠️ SAVE Y REMOVE
    // ============================

    public function save(Video $video, bool $flush = false): void
    {
        $this->getEntityManager()->persist($video);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Video $video, bool $flush = false): void
    {
        $this->getEntityManager()->remove($video);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
