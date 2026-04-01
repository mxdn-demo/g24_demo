<?php

namespace App\Validator;

use App\Dto\Schedule\CreateItem;
use App\Service\ScheduleService;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
class ScheduleIntervalValidator extends ConstraintValidator
{

    public function validate($value, Constraint $constraint): void
    {
        /** @var CreateItem $value */
        if (!$value instanceof CreateItem) {
            return;
        }

        //проверка типа
        if (!array_key_exists($value->type, ScheduleService::TYPES)) {
            $this->context
                ->buildViolation('type')
                ->atPath('type')
                ->addViolation();
        }

        //если с повтором, то должны быть заполнены intervalValue, StartValue
        if ($value->repeat === true) {
            if (intval($value->start) <= 0) {
                $this->context
                    ->buildViolation('isRepeat (==true) -> start')
                    ->atPath('start')
                    ->addViolation();
            }
            if (intval($value->interval) <= 0) {
                $this->context
                    ->buildViolation('isRepeat (==true) -> interval')
                    ->atPath('interval')
                    ->addViolation();
            }

            //если у нас передан тип - по дням, то старт должно быть датой
            if ($value->type == 'time') {

                $isValid = false;
                try {
                    $dt = new \DateTime();
                    $dt->setTimestamp($value->start);
                    $isValid = $dt->getTimestamp() === intval($value->start);
                } catch (\Throwable $e) {
                }
                if (!$isValid) {
                    $this->context
                        ->buildViolation('type (==day) -> start')
                        ->atPath('start')
                        ->addViolation();
                }
            }
        } else {
            //проверяем заполнение intervalValue
            if (intval($value->interval) <= 0) {
                $this->context
                    ->buildViolation('isRepeat (==false) -> interval')
                    ->atPath('interval')
                    ->addViolation();
            }
            //если по времени, пытаемся преобразовать в дату-время
            if ($value->type == 'time') {
                $isValid = false;
                try {
                    $dt = new \DateTime($value->interval);
                    $isValid = $dt->getTimestamp() === intval($value->interval);
                } catch (\Throwable $e) {
                }
                if (!$isValid) {
                    $this->context
                        ->buildViolation('type (==day) -> interval')
                        ->atPath('interval')
                        ->addViolation();
                }
            }
        }
    }
}
