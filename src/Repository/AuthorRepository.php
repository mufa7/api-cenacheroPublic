<?php

namespace App\Repository;

use App\Entity\Author;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class AuthorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Author::class);
    }
    
    // ============================
    // 📋 Listados y filtros
    // ============================

    /**
     * Devuelve todos los autores ordenados por fecha de creación
     */
    public function findAllActive(): array
    {
        return $this->createQueryBuilder('a')
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Devuelve un autor por ID
     */
    public function findActiveById(int $id): ?Author
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Búsqueda por nombre parcial (opcional para frontend)
     */
    public function searchByName(string $name): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('LOWER(a.name) LIKE :name')
            ->setParameter('name', '%' . strtolower($name) . '%')
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // ============================
    // 🛠️ SAVE Y REMOVE
    // ============================

    public function save(Author $author, bool $flush = false): void
    {
        $this->getEntityManager()->persist($author);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Author $author, bool $flush = false): void
    {
        $this->getEntityManager()->remove($author);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
