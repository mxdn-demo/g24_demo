<?php

namespace App\Exception;

class NotFound extends \Exception
{
    public function __construct()
    {
        parent::__construct('Элемент не найден', 404);
    }

    public function getHttpCode()
    {
        return 404;
    }
}
