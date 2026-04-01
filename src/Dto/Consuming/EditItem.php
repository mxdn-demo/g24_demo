<?php

namespace App\Dto\Consuming;

use Symfony\Component\Validator\Constraints as Assert;

class EditItem
{
    #[Assert\NotBlank(message: 'id')]
    public string|int|null $id = null;

    public string|int|float|null $cost = null;

    public ?string $description = null;

    public string|int|null $object = null;

    public string|int|null $expense = null;

    public string|int|null $date = null;
}
