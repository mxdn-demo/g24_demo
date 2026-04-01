<?php

namespace App\Repository;

use App\Entity\Company;
use App\Entity\Consuming;
use App\Entity\ExpenseItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Consuming>
 */
class ConsumingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Consuming::class);
    }

    public function findOneByCompany($id, ?Company $company): ?Consuming
    {
        $qb = $this->createQueryBuilder('c');
        if ($company !== null) {
            $qb->andWhere($qb->expr()->eq('c.company', $company->getId()));
        }
        return $qb->andWhere($qb->expr()->isNull('c.deleted_at'))
            ->andWhere($qb->expr()->eq('c.id', $id))
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function createFindQueryBuilder($objectId, $expenseId, ?\DateTimeImmutable $dateFrom, ?\DateTimeImmutable $dateTo, ?Company $company)
    {
        $qb = $this->createQueryBuilder('c');
        if ($objectId !== null) {
            if (!is_array($objectId)) {
                $objectId = [$objectId];
            }
            $qb->andWhere($qb->expr()->in('c.object', $objectId));
        }

        if ($expenseId !== null) {
            if (!is_array($objectId)) {
                $expenseId = [$expenseId];
            }
            $qb->andWhere($qb->expr()->in('c.expense', $expenseId));
        }
        if ($company !== null) {
            $qb->andWhere($qb->expr()->eq('c.company', $company->getId()));
        }
        if ($dateFrom !== null) {
            $qb->andWhere($qb->expr()->gte('c.date_at', ':dateFrom'));
            $qb->setParameter('dateFrom', $dateFrom, Types::DATETIME_IMMUTABLE);
        }
        if ($dateTo !== null) {
            $qb->andWhere($qb->expr()->lte('c.date_at', ':dateTo'));
            $qb->setParameter('dateTo', $dateTo, Types::DATETIME_IMMUTABLE);
        }
        $qb->andWhere($qb->expr()->isNull('c.deleted_at'));
        return $qb;
    }

    public function findByQueryAndCompany(Company|int|null $company = null, $orderBy = null, $orderType = null, $pageIndex = 1, $pageSize = null, $objectId = null, $expenseId = null, ?\DateTimeImmutable $dateFrom = null, ?\DateTimeImmutable $dateTo = null): array
    {
        $qb = $this->createFindQueryBuilder($objectId, $expenseId, $dateFrom, $dateTo, $company);

        $qb->setFirstResult((($pageIndex ?? 1)- 1 ) * ($pageSize ?? 25));
        $qb->setMaxResults($pageSize ?? 25);

        if ($orderBy) {
            if ($orderBy == 'date') {
                $orderBy = 'date_at';
            }
            $qb->orderBy('c.' . $orderBy, $orderType ?? 'ASC');
        }

        return $qb
            ->getQuery()
            ->getResult()
            ;
    }

    public function totalByQueryAndCompany(Company|int|null $company = null, $objectId = null, $expenseId = null, ?\DateTimeImmutable $dateFrom = null, ?\DateTimeImmutable $dateTo = null): int
    {
        $qb = $this->createFindQueryBuilder($objectId, $expenseId, $dateFrom, $dateTo, $company);

        $qb->select(['count(c.id)']);

        return $qb
            ->getQuery()
            ->getSingleScalarResult()
            ;
    }


//    /**
//     * @return Consuming[] Returns an array of Consuming objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Consuming
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
