<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class UniversalArrayValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint): void
    {
        if (!is_array($value) && !is_object($value)) {
            $value = [$value];
        }

        $errorFlag = true;

        foreach ($value as $item) {
            if (trim($item)) {
                $errorFlag = false;
                break;
            }
        }
        if ($errorFlag) {
            $this->context
                ->buildViolation($constraint->message)
                ->addViolation();
        }
    }
}
