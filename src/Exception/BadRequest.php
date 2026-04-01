<?php

namespace App\Exception;

class BadRequest extends \Exception
{
    public function __construct($message)
    {
        parent::__construct($message, 400);
    }

    public function getHttpCode()
    {
        return 400;
    }
}
