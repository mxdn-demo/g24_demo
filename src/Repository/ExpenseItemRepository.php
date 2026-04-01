<?php

namespace App\Repository;

use App\Entity\Company;
use App\Entity\ExpenseItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ExpenseItem>
 */
class ExpenseItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExpenseItem::class);
    }

    public function getQueryBuilderByQueryAndCompany(Company|int|null $company = null, $query = null, $orderBy = null, $orderType = null, $active = null): QueryBuilder
    {
        $qb = $this->createQueryBuilder('e');

        if ($query !== null) {
            $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $query);
            $text = preg_replace('/\s+/', ' ', $text);
            $text = trim($text);
            $queryArray = explode(' ', $text);
            $subQbArray = [];
            foreach ($queryArray as $item) {
                $subQbArray[] = $qb->expr()->like('e.name', $qb->expr()->literal('%' . $item . '%'));
                $subQbArray[] = $qb->expr()->like('e.description', $qb->expr()->literal('%' . $item . '%'));

            }
            $qb->andWhere($qb->expr()->orX(...$subQbArray));
        }
        if ($company !== null) {
            if ($company instanceof Company) {
                $company = $company->getId();
            }
            $qb->andWhere($qb->expr()->eq('e.company', $company));
        }

        if ($active !== null) {
            $qb->andWhere($qb->expr()->eq('e.active', $qb->expr()->literal($active)));
        }

        if ($orderBy) {
            $qb->orderBy('e.' . $orderBy, $orderType ?? 'ASC');
        }

        $qb->andWhere($qb->expr()->isNull('e.deleted_at'));

        return $qb;
    }
    public function findByQueryAndCompany(Company|int|null $company = null, $query = null, $orderBy = null, $orderType = null, $pageIndex = 1, $pageSize = null, $active = null): array
    {
        $qb = $this->getQueryBuilderByQueryAndCompany($company, $query, $orderBy, $orderType, $active);

        $qb->setFirstResult((($pageIndex ?? 1)- 1 ) * ($pageSize ?? 25));
        $qb->setMaxResults($pageSize ?? 25);

        return $qb
            ->getQuery()
            ->getResult()
            ;
    }

    public function totalByQueryAndCompany(Company|int|null $company = null, $query = null, $active = null)
    {
        $qb = $this->getQueryBuilderByQueryAndCompany($company, $query, null, null, $active);

        $qb->select(['count(e.id)']);

        return $qb
            ->getQuery()
            ->getSingleScalarResult()
            ;
    }

    public function findOneByCompany($id, ?Company $company): ?ExpenseItem
    {
        $qb = $this->createQueryBuilder('e');
        if ($company !== null) {
            $qb->andWhere($qb->expr()->eq('e.company', $company->getId()));
        }
        return $qb->andWhere($qb->expr()->isNull('e.deleted_at'))
            ->andWhere($qb->expr()->eq('e.id', $id))
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findOneByCompanyAndCode($code, ?Company $company): ?ExpenseItem
    {
        $qb = $this->createQueryBuilder('e');
        if ($company !== null) {
            $qb->andWhere($qb->expr()->eq('e.company', $company->getId()));
        }
        return $qb->andWhere($qb->expr()->isNull('e.deleted_at'))
            ->andWhere($qb->expr()->eq('e.code', $qb->expr()->literal($code)))
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    //    /**
    //     * @return ExpenseItem[] Returns an array of ExpenseItem objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('e.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?ExpenseItem
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
