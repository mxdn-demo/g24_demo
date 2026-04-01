<?php

namespace App\Entity;

use App\Repository\DepotRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DepotRepository::class)]
class Depot
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $edited_at = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $deleted_at = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Company $company = null;

    #[ORM\Column]
    private ?int $objects_count = null;

    #[ORM\Column]
    private ?int $notify_mileage_value = 0;

    #[ORM\Column]
    private ?float $notify_engine_hours_value = 0.0;

    #[ORM\Column]
    private ?int $notify_day_value = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }

    public function getEditedAt(): ?\DateTimeImmutable
    {
        return $this->edited_at;
    }

    public function setEditedAt(\DateTimeImmutable $edited_at): static
    {
        $this->edited_at = $edited_at;

        return $this;
    }

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deleted_at;
    }

    public function setDeletedAt(?\DateTimeImmutable $deleted_at): static
    {
        $this->deleted_at = $deleted_at;

        return $this;
    }

    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
        $this->edited_at = new \DateTimeImmutable();
        $this->objects_count = 0;
    }

    public function getCompany(): ?Company
    {
        return $this->company;
    }

    public function setCompany(?Company $company): static
    {
        $this->company = $company;

        return $this;
    }

    public function __toJson(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'company' => [
                'id' => $this->company?->getId() ?? null,
                'name' => $this->company?->getName() ?? null
            ],
            'created' => $this->created_at?->getTimestamp() ?? null,
            'edited' => $this->edited_at?->getTimestamp() ?? null,
            'objectsCount' => $this->objects_count ?? 0,
            'notifyDayValue' => $this->notify_day_value ?? 0,
            'notifyMileageValue' => $this->notify_mileage_value ?? 0,
            'notifyEngineHoursValue' => $this->notify_engine_hours_value ?? 0.0
        ];
    }

    public function getObjectsCount(): ?int
    {
        return $this->objects_count;
    }

    public function setObjectsCount(int $objects_count): static
    {
        $this->objects_count = $objects_count;

        return $this;
    }

    public function getNotifyMileageValue(): ?int
    {
        return $this->notify_mileage_value;
    }

    public function setNotifyMileageValue(int $notify_mileage_value): static
    {
        $this->notify_mileage_value = $notify_mileage_value;

        return $this;
    }

    public function getNotifyEngineHoursValue(): ?float
    {
        return $this->notify_engine_hours_value;
    }

    public function setNotifyEngineHoursValue(float $notify_engine_hours_value): static
    {
        $this->notify_engine_hours_value = $notify_engine_hours_value;

        return $this;
    }

    public function getNotifyDayValue(): ?int
    {
        return $this->notify_day_value;
    }

    public function setNotifyDayValue(int $notify_day_value): static
    {
        $this->notify_day_value = $notify_day_value;

        return $this;
    }
}
