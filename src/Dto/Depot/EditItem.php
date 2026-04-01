<?php

namespace App\Dto\Depot;

use Symfony\Component\Validator\Constraints as Assert;

class EditItem
{
    public ?string $name = null;

    public string|int|null $notifyMileageValue = 0;
    public string|float|null $notifyEngineHoursValue = 0.0;
    public string|int|null $notifyDayValue = 0;

}
