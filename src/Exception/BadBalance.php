<?php

namespace App\Exception;

class BadBalance extends \Exception
{
    public function __construct()
    {
        parent::__construct('Для создания элемента необходимо пополнить баланс', 402);
    }

    public function getHttpCode()
    {
        return 402;
    }
}
