<?php

namespace App\Helper;

class DateHelper
{
    public static function createFromTimestamp(int $timestamp, string $class = \DateTimeImmutable::class)
    {
        $dt = new $class();
        return $dt->setTimestamp($timestamp);
    }
}
