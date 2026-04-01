<?php

namespace App\Helper;

class IntegrationHelper
{
    public static function generateClass($code)
    {
        $code = ucfirst(lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $code)))));
        return '\App\Helper\Integration\\' . $code;
    }
}
