<?php

namespace App\Repository;

use App\Entity\Company;
use App\Entity\Depot;
use App\Entity\User;
use App\Entity\UserRight;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Depot>
 */
class DepotRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Depot::class);
    }

    public function findOneByUser(int|User $value): ?Depot
        {
            if ($value instanceof User) {
                $value = $value->getId();
            }
            return $this->createQueryBuilder('d')
                ->andWhere('IDENTITY(d.user) = :val')
                ->andWhere('d.deleted_at is null')
                ->setParameter('val', $value)
                ->getQuery()
                ->getOneOrNullResult()
            ;
        }

    public function findByCriteria(?UserRight $userRights = null, ?Company $company = null, $query = null, $orderBy = null, $orderType = null, $pageIndex = 1, $pageSize = null): array
    {
        $qb = $this->createQueryBuilder('d');
        if ($query) {
            $qb->andWhere($qb->expr()->like('UPPER(d.name)', $qb->expr()->literal('%' . mb_strtoupper($query) . '%')));
        }
        if ($orderBy) {
            $qb->orderBy('d.' . $orderBy, $orderType ?? 'ASC');
        }

        $qb->andWhere(
            $qb->expr()->isNull('d.deleted_at')
        );

        if ($userRights instanceof UserRight) {
            $qb->andWhere($qb->expr()->in('d.id', $userRights->getViewDepot()));
        }

        if ($company instanceof Company) {
            $qb->andWhere($qb->expr()->eq('d.company', $company->getId()));
        }

        $qb->setFirstResult((($pageIndex ?? 1)- 1 ) * ($pageSize ?? 25));
        $qb->setMaxResults($pageSize ?? 25);


        return $qb
            ->getQuery()
            ->getResult()
        ;
    }

    public function findOneById(?UserRight $userRights = null, ?Company $company = null, ?int $id = null): ?Depot
    {
        $qb = $this->createQueryBuilder('d');

        $qb->andWhere(
            $qb->expr()->isNull('d.deleted_at')
        );

        if ($userRights instanceof UserRight) {
            if (count($userRights->getViewDepot()) > 0) {
                if (!in_array($id, $userRights->getViewDepot())) {
                    return null;
                }
            }
        }

        if ($id) {
            $qb->andWhere($qb->expr()->eq('d.id', $id));
        }

        if ($company instanceof Company) {
            $qb->andWhere($qb->expr()->eq('d.company', $company->getId()));
        }
        $qb->setMaxResults(1);
        return $qb
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    public function findOneByIdForEdit(?UserRight $userRights = null, ?Company $company = null, ?int $id = null): ?Depot
    {
        $qb = $this->createQueryBuilder('d');

        $qb->andWhere(
            $qb->expr()->isNull('d.deleted_at')
        );

        if ($userRights instanceof UserRight) {
            if (count($userRights->getEditDepot()) > 0) {
                if (!in_array($id, $userRights->getEditDepot())) {
                    return null;
                }
            }
        }

        if ($id) {
            $qb->andWhere($qb->expr()->eq('d.id', $id));
        }

        if ($company instanceof Company) {
            $qb->andWhere($qb->expr()->eq('d.company', $company->getId()));
        }
        return $qb
            ->getQuery()
            ->getOneOrNullResult()
            ;
    }

    public function totalCountByCriteria(UserRight $userRights = null, ?Company $company = null, $query = null): int
    {
        $qb = $this->createQueryBuilder('d');
        $qb->select('count(d.id)');
        if ($query) {
            $qb->andWhere($qb->expr()->like('UPPER(d.name)', $qb->expr()->literal('%' . mb_strtoupper($query) . '%')));
        }
        $qb->andWhere(
            $qb->expr()->isNull('d.deleted_at')
        );

        if ($userRights instanceof UserRight) {
            $qb->andWhere($qb->expr()->in('d.id', $userRights->getViewDepot()));
        }

        if ($company instanceof Company) {
            $qb->andWhere($qb->expr()->eq('d.company', $company->getId()));
        }

        return $qb
            ->getQuery()
            ->getSingleScalarResult()
        ;
    }

    //    /**
    //     * @return Depot[] Returns an array of Depot objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('d')
    //            ->andWhere('d.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('d.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Depot
    //    {
    //        return $this->createQueryBuilder('d')
    //            ->andWhere('d.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
