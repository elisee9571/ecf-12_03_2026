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

    public function findPaginate(
        User|UserInterface $user,
        ?int               $page = 1,
        ?int               $size = 10,
        ?string            $q = null,
        ?string            $status = null,
    ): array
    {
        $page = max(1, (int)$page);
        $size = max(10, (int)$size);
        $offset = ($page - 1) * $size;

        $countQueryBuilder = $this->createQueryBuilder('t')
            ->select('COUNT(t)')
            ->where('t.user = :userId')
            ->setParameter('userId', $user->getId());


        $tasksQueryBuilder = $this->createQueryBuilder('t')
            ->where('t.user = :userId')
            ->setParameter('userId', $user->getId())
            ->setFirstResult($offset)
            ->setMaxResults($size);

        if (!empty($q)) {
            $countQueryBuilder->andWhere('t.title LIKE :q')
                ->setParameter('q', '%' . $q . '%');

            $tasksQueryBuilder->andWhere('t.title LIKE :q')
                ->setParameter('q', '%' . $q . '%');
        }

        if (!empty($status)) {
            $countQueryBuilder->andWhere('t.status = :status')
                ->setParameter('status', $status);

            $tasksQueryBuilder->andWhere('t.status = :status')
                ->setParameter('status', $status);
        }

        $count = $countQueryBuilder->getQuery()->getSingleScalarResult();
        $tasks = $tasksQueryBuilder->getQuery()->getResult();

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
