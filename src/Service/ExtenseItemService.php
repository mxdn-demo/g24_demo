<?php

namespace App\Service;

use App\Dto\ExpenseItem\CreateItem;
use App\Dto\ExpenseItem\EditItem;
use App\Entity\Company;
use App\Entity\ExpenseItem;
use App\Exception\NotFound;
use App\Helper\ItemsHelper;
use App\Repository\ExpenseItemRepository;
use Doctrine\ORM\EntityManagerInterface;

class ExtenseItemService
{
    public function __construct(private EntityManagerInterface $entityManager, private ExpenseItemRepository $expenseItemRepository)
    {

    }

    public function create(CreateItem $item, Company $company, bool $system = false, string $code = null)
    {
        $expense = new ExpenseItem();
        $expense->setName($item->name)
            ->setActive($item->active)
            ->setDescription($item->description)
            ->setAddedAt(new \DateTimeImmutable())
            ->setEditedAt(new \DateTimeImmutable())
            ->setCompany($company)
            ->setSystem($system)
            ->setCode($code)
            ;
        $this->entityManager->persist($expense);
        $this->entityManager->flush();
        return $expense;
    }
    public function edit(EditItem $item, Company $company)
    {
        $expense = $this->expenseItemRepository->findOneByCompany($item->id, $company);
        if (!$expense) {
            throw new NotFound();
        }
        if ($item->name) {
            if (mb_strlen(trim($item->name)) > 0) {
                $expense->setName($item->name);
            }
        }
        if ($item->description) {
            $expense->setDescription($item->description);
        }
        if ($item->active !== null) {
            $expense->setActive($item->active);
        }
        $expense->setEditedAt(new \DateTimeImmutable());
        $this->entityManager->persist($expense);
        $this->entityManager->flush();
        return $expense;
    }

    public function remove($id, Company $company)
    {
        $expense = $this->expenseItemRepository->findOneByCompany($id, $company);
        if (!$expense) {
            throw new NotFound();
        }
        $expense->setEditedAt(new \DateTimeImmutable());
        $expense->setDeletedAt(new \DateTimeImmutable());
        $this->entityManager->persist($expense);
        $this->entityManager->flush();
        return true;
    }

    public function get($id, Company $company)
    {
        $expense = $this->expenseItemRepository->findOneByCompany($id, $company);
        if (!$expense) {
            throw new NotFound();
        }
        return $expense;
    }

    public function list(?Company $company, $query = null, $orderBy = null, $orderType = null, $pageIndex = 1, $pageSize = 25, $active = null)
    {
        $items = $this->expenseItemRepository->findByQueryAndCompany($company, $query, $orderBy, $orderType, $pageIndex, $pageSize, $active);
        if ($query && count($items) <= 0) {
            $pageIndex = 1;
            $items = $this->expenseItemRepository->findByQueryAndCompany($company, $query, $orderBy, $orderType, $pageIndex, $pageSize, $active);
        }
        $total = $this->expenseItemRepository->totalByQueryAndCompany($company, $query, $active);
        return new ItemsHelper($items, $pageIndex ?? 1, $pageSize ?? 25, $total ?? 0);
    }

    public function initReference(Company $company)
    {
        $initValues = [
            'Парковка', 'Платные дороги', 'Прочее'
        ];
        $this->create(new CreateItem('Топливо', true), $company, true, 'fuel');
        $this->create(new CreateItem('ТО', true), $company, true, 'mainten');
        foreach ($initValues as $value) {
            $this->create(new CreateItem($value, true), $company);
        }
    }
}
