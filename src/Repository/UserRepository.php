<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 * Repositorio personalizado para la entidad User.
 * Contiene métodos útiles para consultar usuarios según criterios específicos.
 *
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    // ============================
    // 🔍 Búsquedas por estado/email/ID
    // ============================

    /**
     * Busca un usuario activo por su ID.
     *
     * @param int $id
     * @return User|null
     */
    public function findActiveById(int $id): ?User
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.id = :id')
            ->andWhere('u.isActive = true')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Busca un usuario activo por su email.
     *
     * @param string $email
     * @return User|null
     */
    public function findActiveByEmail(string $email): ?User
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.email = :email')
            ->andWhere('u.isActive = true')
            ->setParameter('email', $email)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Verifica si un email está en uso por otro usuario distinto al proporcionado.
     *
     * @param string $email
     * @param int $excludeUserId
     * @return bool
     */
    public function isEmailTakenByAnotherUser(string $email, int $excludeUserId): bool
    {
        return (bool) $this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->andWhere('u.email = :email')
            ->andWhere('u.id != :excludeId')
            ->setParameter('email', $email)
            ->setParameter('excludeId', $excludeUserId)
            ->getQuery()
            ->getSingleScalarResult();
    }

    // ============================
    // 📋 Listados y filtros
    // ============================

    /**
     * Obtiene todos los usuarios activos.
     *
     * @return User[]
     */
    public function findAllActive(): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.isActive = true')
            ->orderBy('u.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtiene todos los usuarios con un rol específico.
     *
     * @param string $role
     * @return User[]
     */
    public function findByRole(string $role): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('JSON_CONTAINS(u.roles, :role) = 1')
            ->setParameter('role', json_encode($role))
            ->getQuery()
            ->getResult();
    }

    /**
     * Obtiene todos los usuarios con un rol ROLE_ADMIN
     *
     */
    public function findAdmins(): array
    {
        return $this->createQueryBuilder('u')
            ->where('u.roles LIKE :role')
            ->setParameter('role', '%ROLE_ADMIN%')
            ->getQuery()
            ->getResult();
    }

    /**
     * Busca usuarios por nombre parcial (útil para búsquedas).
     *
     * @param string $name
     * @return User[]
     */
    public function searchByName(string $name): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('LOWER(u.name) LIKE :name')
            ->setParameter('name', '%' . strtolower($name) . '%')
            ->orderBy('u.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    // ============================
    // 🛠️ Utilidades administrativas
    // ============================

    /**
     * Verifica si un usuario está desactivado.
     *
     * @param int $id
     * @return bool
     */
    public function isUserInactive(int $id): bool
    {
        return (bool) $this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->andWhere('u.id = :id')
            ->andWhere('u.isActive = false')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Devuelve el número total de usuarios activos.
     *
     * @return int
     */
    public function countActiveUsers(): int
    {
        return (int) $this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->andWhere('u.isActive = true')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Devuelve el número total de usuarios desactivados.
     *
     * @return int
     */
    public function countInactiveUsers(): int
    {
        return (int) $this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->andWhere('u.isActive = false')
            ->getQuery()
            ->getSingleScalarResult();
    }


    // ============================
    // 🛠️ SAVE Y REMOVE
    // ============================

    /**
     * Guardar datos de un usuario.
     */
    public function save(User $user, bool $flush = false): void
    {
        $this->getEntityManager()->persist($user);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(User $user, bool $flush = false): void
    {
        $this->getEntityManager()->remove($user);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
