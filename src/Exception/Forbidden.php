<?php

namespace App\Exception;

class Forbidden extends \Exception
{
    public function __construct()
    {
        parent::__construct('Нет доступа', 403);
    }

    public function getHttpCode()
    {
        return 403;
    }
}
