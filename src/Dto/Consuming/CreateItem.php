<?php

namespace App\Dto\Consuming;

use Symfony\Component\Validator\Constraints as Assert;

class CreateItem
{
    #[Assert\NotBlank(message: 'cost')]
    public string|int|float $cost;

    public ?string $description = null;

    #[Assert\NotBlank(message: 'object')]
    public string|int $object;

    #[Assert\NotBlank(message: 'expense')]
    public string|int $expense;

    #[Assert\NotBlank(message: 'date')]
    public string|int $date;
}
