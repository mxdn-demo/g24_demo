<?php

namespace App\Message;

final class AnalyzeObjectData
{
    /*
     * Add whatever properties and methods you need
     * to hold the data for this message class.
     */

     public function __construct(
         public readonly string|int $objectId,
         public readonly string|int|float $mileage,
         public readonly string|int|float $engineHours,
     ) {
     }
}
