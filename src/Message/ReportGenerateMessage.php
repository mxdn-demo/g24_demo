<?php

namespace App\Message;

use App\Entity\Report;

final class ReportGenerateMessage
{
    /*
     * Add whatever properties and methods you need
     * to hold the data for this message class.
     */

     public function __construct(
         public Report $report
     ) {
     }
}
