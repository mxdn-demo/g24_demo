<?php

namespace App\Dto\ExpenseItem;
use Symfony\Component\Validator\Constraints as Assert;

class EditItem
{
    #[Assert\NotBlank(message: 'id')]
    public int|string|null $id = null;

    public ?string $name = null;

    public ?bool $active = null;

    public ?string $description = null;
}
