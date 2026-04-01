<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]

class UniversalArray extends Constraint
{
    public string $message = 'Your array is wrong';

    public function validatedBy(): string
    {
        return static::class.'Validator';
    }

    public function __construct(mixed $options = null, ?array $groups = null, mixed $payload = null, ?string $message = null)
    {
        if ($message) {
            $this->message = $message;
        }
        parent::__construct($options, $groups, $payload);
    }
}
