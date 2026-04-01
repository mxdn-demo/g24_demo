<?php

namespace App\Dto\ExpenseItem;
use Symfony\Component\Validator\Constraints as Assert;

class CreateItem
{
    #[Assert\NotBlank(message: 'name')]
    public ?string $name = null;

    #[Assert\NotNull(message: 'active')]
    public ?bool $active = null;

    public ?string $description = null;

    public function __construct($name = null, $active = null, $description = null)
    {
        $this->description = $description;
        $this->active = $active;
        $this->name = $name;
    }
}
