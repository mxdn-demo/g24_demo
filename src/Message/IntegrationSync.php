<?php

namespace App\Message;

use App\Entity\Integration;

final class IntegrationSync
{
    /*
     * Add whatever properties and methods you need
     * to hold the data for this message class.
     */

     public function __construct(
         public readonly Integration $integration,
     ) {
     }
}
