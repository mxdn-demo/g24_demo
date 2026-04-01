<?php

namespace App\Exception;

class AlreadyRegister extends \Exception
{
    public function getHttpCode()
    {
        return 406;
    }
}
