<?php

namespace App\Repository;

use App\Entity\Task;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @extends ServiceEntityRepository<Task>
 */
class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    public function findByTitle(User|UserInterface $user, string $q): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.title LIKE :q')
            ->andWhere('t.user = :userId')
            ->setParameter('q', '%' . $q . '%')
            ->setParameter('userId', $user->getId())
            ->getQuery()
            ->getResult();
    }

    public function findPaginate(User|UserInterface $user, ?int $page = 1, ?int $size = 10): array
    {
        $offset = ($page - 1) * $size;

        $count = $this->createQueryBuilder('t')
            ->select('COUNT(t)')
            ->where('t.user = :userId')
            ->setParameter('userId', $user->getId())
            ->getQuery()
            ->getSingleScalarResult();

        $tasks = $this->createQueryBuilder('t')
            ->where('t.user = :userId')
            ->setParameter('userId', $user->getId())
            ->setFirstResult($offset)
            ->setMaxResults($size)
            ->getQuery()
            ->getResult();

        return [
            'tasks' => $tasks,
            'count' => $count
        ];
    }

    //    /**
    //     * @return Task[] Returns an array of Task objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('t.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Task
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
