<?php

namespace App\Repository;

use App\Entity\Publication;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PublicationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Publication::class);
    }

    // ============================
    // 📋 Listados y filtros
    // ============================

    /**
     * Devuelve publicaciones por tipo y visibilidad usando SQL nativo
     *
     * @param string $category Discriminador de herencia (ej. 'academica')
     * @param string $visibility Visibilidad ('public', 'private', 'draft')
     * @return array
     */
    public function findByCategoryAndVisibility(string $categorySlug, string $visibility): array
    {
        return $this->createQueryBuilder('p')
            ->join('p.category', 'c')
            ->where('c.slug = :category')
            ->andWhere('p.visibility = :visibility')
            ->setParameter('category', $categorySlug)
            ->setParameter('visibility', $visibility)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }



    /**
     * Devuelve todas las publicaciones para administración
     *
     * @return Publication[]
     */
    public function findAllForAdmin(): array
    {
        return $this->createQueryBuilder('p')
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findFullById(int $id): ?Publication
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.author', 'a')->addSelect('a')
            ->leftJoin('p.category', 'c')->addSelect('c')
            ->where('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleResult();
    }


    // ============================
    // 🛠️ SAVE Y REMOVE
    // ============================

    public function save(Publication $publication, bool $flush = false): void
    {
        $this->getEntityManager()->persist($publication);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Publication $publication, bool $flush = false): void
    {
        $this->getEntityManager()->remove($publication);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
