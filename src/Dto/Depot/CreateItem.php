<?php

namespace App\Dto\Depot;

use Symfony\Component\Validator\Constraints as Assert;

class CreateItem
{
    #[Assert\NotBlank(message: 'name')]
    public ?string $name = null;

    public string|int|null $notifyMileageValue = 0;
    public string|float|null $notifyEngineHoursValue = 0.0;
    public string|int|null $notifyDayValue = 0;

    public function __construct($name = null, $notifyDayValue = 0, $notifyMileageValue = 0, $notifyEngineHoursValue = 0.0)
    {
        $this->name = $name;
        $this->notifyDayValue = $notifyDayValue;
        $this->notifyMileageValue = $notifyMileageValue;
        $this->notifyEngineHoursValue = $notifyEngineHoursValue;
    }

}
