<?php

namespace App\Service;

use App\Dto\Depot\CreateItem;
use App\Dto\Depot\EditItem;
use App\Entity\Company;
use App\Entity\Depot;
use App\Entity\User;
use App\Exception\BadRequest;
use App\Exception\NotFound;
use App\Helper\ExternalUser;
use App\Helper\ItemsHelper;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

class DepotService
{
    public function __construct(private EntityManagerInterface $entityManager, private RightsService $rightsService, private Security $security)
    {
    }

    public function list($query = null, $orderBy = null, $orderType = null, $pageIndex = 1, $pageSize = 25)
    {
        //права. Если это обычный юзер, то запрашиваем доступные для просмотра депо
        $rights = null;
        if (!($this->security->isGranted(User::ROLE_COMPANY_ADMIN) || $this->security->isGranted(User::ROLE_ROOT))) {
            if (count($this->rightsService->getRights()->getViewDepot()) > 0) {
                $rights = $this->rightsService->getRights();
            }
        }
        $company = $this->security->getUser()->getCompany();
        if ($this->security->isGranted(User::ROLE_ROOT)) {
            $company = null;
        }

        $items = $this->entityManager->getRepository(Depot::class)->findByCriteria($rights, $company, $query, $orderBy, $orderType, $pageIndex, $pageSize);
        if ($query && count($items) <= 0) {
            $pageIndex = 1;
            $items = $this->entityManager->getRepository(Depot::class)->findByCriteria($rights, $company, $query, $orderBy, $orderType, $pageIndex, $pageSize);
        }
        $total = $this->entityManager->getRepository(Depot::class)->totalCountByCriteria($rights,$company, $query);
        return new ItemsHelper($items, $pageIndex ?? 1, $pageSize ?? 25, $total ?? 0);
    }

    public function get(int $depotId)
    {
        $rights = null;
        if (!($this->security->isGranted(User::ROLE_COMPANY_ADMIN) || $this->security->isGranted(User::ROLE_ROOT))) {
            if (count($this->rightsService->getRights()->getViewDepot()) > 0) {
                $rights = $this->rightsService->getRights();
            }
        }
        $company = $this->security->getUser()->getCompany();
        if ($this->security->isGranted(User::ROLE_ROOT)) {
            $company = null;
        }

        $item = $this->entityManager->getRepository(Depot::class)->findOneById($rights, $company, $depotId);
        if (!$item) {
            throw new NotFound();
        }
        return $item;
    }

    public function create(CreateItem $createItem, ?Company $company)
    {
        $depot = (new Depot())
            ->setCompany($company)
            ->setName($createItem->name)
            ->setNotifyDayValue(intval($createItem->notifyDayValue ?? 0))
            ->setNotifyMileageValue(intval($createItem->notifyMileageValue ?? 0))
            ->setNotifyEngineHoursValue(floatval($createItem->notifyEngineHoursValue ?? 0))
            ;
        $this->entityManager->persist($depot);
        $this->entityManager->flush();
        return $depot;
    }

    public function remove(int $depotId, ?Company $company)
    {
        $item = $this->entityManager->getRepository(Depot::class)->findOneBy(['company' => $company, 'id' => $depotId]);
        if (!$item) {
            throw new NotFound();
        }
        if ($item->getObjectsCount() > 0) {
            throw new BadRequest('В гараже есть объекты. Переместите их в другой гараж или удалите перед удалением гаража');
        }
        $item->setDeletedAt(new \DateTimeImmutable());
        $this->entityManager->persist($item);
        $this->entityManager->flush();
        return true;
    }

    public function edit(int $depotId, EditItem $editItem)
    {
        $rights = null;
        if (!($this->security->isGranted(User::ROLE_COMPANY_ADMIN) || $this->security->isGranted(User::ROLE_ROOT))) {
            if (count($this->rightsService->getRights()->getEditDepot()) > 0) {
                $rights = $this->rightsService->getRights();
            }
        }
        $company = $this->security->getUser()->getCompany();
        if ($this->security->isGranted(User::ROLE_ROOT)) {
            $company = null;
        }

        /** @var Depot $item */
        $item = $this->entityManager->getRepository(Depot::class)->findOneByIdForEdit($rights, $company, $depotId);
        if (!$item) {
            throw new NotFound();
        }
        if ($editItem->name) {
            $item->setName($editItem->name);
        }
        if ($editItem->notifyEngineHoursValue) {
            $item->setNotifyEngineHoursValue(floatval($editItem->notifyEngineHoursValue));
        }
        if ($editItem->notifyMileageValue) {
            $item->setNotifyMileageValue(intval($editItem->notifyMileageValue));
        }
        if ($editItem->notifyDayValue) {
            $item->setNotifyDayValue(intval($editItem->notifyDayValue));
        }
        $item->setEditedAt(new \DateTimeImmutable());
        $this->entityManager->persist($item);
        $this->entityManager->flush();

        return $item;
    }
}
