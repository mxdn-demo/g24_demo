<?php

namespace App\Service;

use App\Dto\Consuming\CreateItem;
use App\Dto\Consuming\EditItem;
use App\Entity\CObject;
use App\Entity\Company;
use App\Entity\Consuming;
use App\Exception\BadBalance;
use App\Exception\Forbidden;
use App\Exception\NotFound;
use App\Helper\CompanyHelper;
use App\Helper\ItemsHelper;
use App\Repository\CObjectRepository;
use App\Repository\ConsumingRepository;
use App\Repository\ExpenseItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Money\Money;
use Symfony\Contracts\Cache\CacheInterface;

class ConsumingService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private CObjectRepository $objectRepository,
        private ExpenseItemRepository $expenseItemRepository,
        private CacheInterface $cache
    ) {
    }

    /**
     * Очистка кэша дашборда
     * @param Company $company
     * @param \DateTimeInterface $dateAt
     * @return void
     * @throws \Psr\Cache\InvalidArgumentException
     */
    private function clearDashboardCache(Company $company, \DateTimeInterface $dateAt): void
    {
        $now = new \DateTimeImmutable();
        $dateAtMonth = $dateAt->format('Y-m');
        $nowMonth = $now->format('Y-m');
        $prevMonth = $now->modify('-1 month')->format('Y-m');

        // Clear current month cache
        if ($dateAtMonth == $nowMonth) {
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.breakdown', $company));
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.spenders', $company));
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.readiness', $company));
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.mileage', $company));
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.expense', $company));
        }

        // Clear previous month cache
        if ($dateAtMonth == $prevMonth) {
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.breakdown', $company));
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.spenders', $company));
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.readiness', $company));
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.mileage', $company));
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.expense', $company));

            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.spenders_prev_month', $company));
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.mileage_prev_month', $company));
            $this->cache->delete(CompanyHelper::getCacheKey('dashboard.expense_prev_month', $company));
        }
    }

    /**
     * Создание расхода
     * @param Company $company
     * @param CreateItem $createItem
     * @return Consuming
     * @throws Forbidden
     * @throws \Psr\Cache\InvalidArgumentException
     */
    public function create(Company $company, CreateItem $createItem)
    {
        //Проверяем баланс. Если списания будут больше чем баланс - блокируем запись
        /** @var Money $cost */
        CompanyHelper::checkBalance($company, $this->entityManager);

        $cost = CompanyHelper::generateMoneyObjectFromPrice($createItem->cost, $company);
        $date = new \DateTimeImmutable();
        $date = $date->setTimestamp(intval($createItem->date));

        //ищем объект
        $object = $this->objectRepository->getOneByCompanyAndId($createItem->object, $company);
        if (!$object) {
            throw new Forbidden();
        }
        //ищем статью расходов
        $expense = $this->expenseItemRepository->findOneByCompany($createItem->expense, $company);
        if (!$expense) {
            throw new Forbidden();
        }

        $consuming = new Consuming();
        $consuming->setDescription($createItem->description)
            ->setCompany($company)
            ->setCost($cost)
            ->setDateAt($date)
            ->setObject($object)
            ->setExpense($expense)
            ;

        $this->entityManager->persist($consuming);
        $this->entityManager->flush();

        $this->clearDashboardCache($company, $date);

        return $consuming;
    }

    /**
     * Редактирование расхода
     * @param Company $company
     * @param EditItem $editItem
     * @return Consuming
     * @throws Forbidden
     * @throws NotFound
     * @throws \Psr\Cache\InvalidArgumentException
     */
    public function edit(Company $company, EditItem $editItem)
    {
        /** @var Consuming $consuming */
        $consuming = $this->entityManager->getRepository(Consuming::class)->findOneByCompany($editItem->id, $company);
        if (!$consuming) {
            throw new NotFound();
        }

        if ($consuming->getTask() !== null) {
            throw new Forbidden();
        }

        $oldDate = $consuming->getDateAt();
        $this->clearDashboardCache($company, $oldDate);

        if ($editItem->expense !== null) {
            //ищем статью расходов
            $expense = $this->expenseItemRepository->findOneByCompany($editItem->expense, $company);
            if (!$expense) {
                throw new Forbidden();
            }
            $consuming->setExpense($expense);
        }

        if ($editItem->date !== null) {
            $date = new \DateTimeImmutable();
            $date = $date->setTimestamp($editItem->date);
            $consuming->setDateAt($date);
            $this->clearDashboardCache($company, $date);
        }

        if ($editItem->object !== null) {
            $object = $this->objectRepository->getOneByCompanyAndId($editItem->object, $company);
            if (!$object) {
                throw new Forbidden();
            }
            $consuming->setObject($object);
        }

        if ($editItem->cost !== null) {
            $cost = CompanyHelper::generateMoneyObjectFromPrice($editItem->cost, $company);
            $consuming->setCost($cost);
        }

        if ($editItem->description) {
            $consuming->setDescription($editItem->description);
        }

        $consuming->setEditedAt(new \DateTimeImmutable());

        $this->entityManager->persist($consuming);
        $this->entityManager->flush();
        return $consuming;
    }

    /**
     * Получение расхода
     * @param Company $company
     * @param $id
     * @return Consuming
     * @throws NotFound
     */
    public function get(Company $company, $id)
    {
        /** @var Consuming $consuming */
        $consuming = $this->entityManager->getRepository(Consuming::class)->findOneByCompany($id, $company);
        if (!$consuming) {
            throw new NotFound();
        }
        return $consuming;
    }

    /**
     * Удаление расхода
     * @param Company $company
     * @param $id
     * @return true
     * @throws NotFound
     * @throws \Psr\Cache\InvalidArgumentException
     */
    public function remove(Company $company, $id)
    {
        /** @var Consuming $consuming */
        $consuming = $this->entityManager->getRepository(Consuming::class)->findOneByCompany($id, $company);
        if (!$consuming) {
            throw new NotFound();
        }
        if ($consuming->getTask() !== null) {
            throw new Forbidden();
        }
        $dateAt = $consuming->getDateAt();

        $consuming->setDeletedAt(new \DateTimeImmutable());
        $this->entityManager->persist($consuming);
        $this->entityManager->flush();

        $this->clearDashboardCache($company, $dateAt);

        return true;
    }

    /**
     * Список расходов
     * @param Company|null $company
     * @param $orderBy
     * @param $orderType
     * @param int $pageIndex
     * @param $pageSize
     * @param $objectId
     * @param $expenseId
     * @param $dateFrom
     * @param $dateTo
     * @return ItemsHelper
     */
    public function list(Company $company = null, $orderBy = null, $orderType = null, $pageIndex = 1, $pageSize = null, $objectId = null, $expenseId = null, $dateFrom = null, $dateTo = null)
    {
        if ($dateFrom && !$dateFrom instanceof \DateTimeImmutable) {
            $dateFromObj = new \DateTimeImmutable();
            $dateFromObj = $dateFromObj->setTimestamp($dateFrom);
        } else {
            $dateFromObj = $dateFrom;
        }
        if ($dateFrom && !$dateTo instanceof \DateTimeImmutable) {
            $dateToObj = new \DateTimeImmutable();
            $dateToObj = $dateToObj->setTimestamp($dateTo);
        } else {
            $dateToObj = $dateTo;
        }

        /** @var ConsumingRepository $consumingRepo */
        $consumingRepo = $this->entityManager->getRepository(Consuming::class);
        $items = $consumingRepo->findByQueryAndCompany($company, $orderBy, $orderType, $pageIndex, $pageSize, $objectId,$expenseId, $dateFromObj, $dateToObj);
        $total = $consumingRepo->totalByQueryAndCompany($company, $objectId,$expenseId, $dateFromObj, $dateToObj);
        return new ItemsHelper($items, $pageIndex ?? 1, $pageSize ?? 25, $total ?? 0);
    }


}
