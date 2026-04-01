<?php

namespace App\Entity;

use App\Repository\ConsumingRepository;
use Doctrine\ORM\Mapping as ORM;
use Money\Money;

#[ORM\Entity(repositoryClass: ConsumingRepository::class)]
class Consuming
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Company $company = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?ExpenseItem $expense = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?CObject $object = null;

    #[ORM\Column(type: 'money')]
    private ?Money $cost = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $date_at = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $edited_at = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $deleted_at = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne]
    private ?Task $task = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getExpense(): ?ExpenseItem
    {
        return $this->expense;
    }

    public function setExpense(?ExpenseItem $expense): static
    {
        $this->expense = $expense;

        return $this;
    }

    public function getObject(): ?CObject
    {
        return $this->object;
    }

    public function setObject(?CObject $object): static
    {
        $this->object = $object;

        return $this;
    }

    public function getCost(): ?Money
    {
        return $this->cost;
    }

    public function setCost(Money $cost): static
    {
        $this->cost = $cost;

        return $this;
    }

    public function getDateAt(): ?\DateTimeImmutable
    {
        return $this->date_at;
    }

    public function setDateAt(\DateTimeImmutable $date_at): static
    {
        $this->date_at = $date_at;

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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
        $this->edited_at = new \DateTimeImmutable();
    }

    public function __toJson()
    {
        return [
            'id' => $this->id,
            'company' => [
                'id' => $this->company->getId(),
                'name' => $this->company->getName()
            ],
            'expense' => [
                'id' => $this->expense->getId(),
                'name' => $this->expense->getName()
            ],
            'object' => [
                'id' => $this->object->getId(),
                'name' => $this->object->getName(),
                'number' => $this->object->getNumber(),
            ],
            'date' => $this->date_at?->getTimestamp() ?? null,
            'created' => $this->created_at?->getTimestamp() ?? null,
            'edited' => $this->edited_at?->getTimestamp() ?? null,
            'cost' => round(intval($this->cost?->getAmount() ?? '0') / 100)
        ];
    }

    public function getTask(): ?Task
    {
        return $this->task;
    }

    public function setTask(?Task $task): static
    {
        $this->task = $task;

        return $this;
    }
}
