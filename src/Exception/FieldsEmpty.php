<?php

namespace App\Exception;

class FieldsEmpty extends \Exception
{
    public function __construct($fields)
    {
        parent::__construct('Обнаружена ошибка в следующих полях: ' . implode(',', $fields), 400);
    }

    public function getHttpCode()
    {
        return 400;
    }
}
