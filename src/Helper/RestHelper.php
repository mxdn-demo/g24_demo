<?php

namespace App\Helper;

class RestHelper
{
    /**
     * превращает запись типа +id в [id, asc]
     * @param $order
     * @return array|null[]
     */
    public static function getSortField($order)
    {
        if (!$order) {
            return [null, null];
        }
        if (($order[0] ?? '') == '+') {
            return [substr($order, 1), 'ASC'];
        }
        if (($order[0] ?? '') == '-') {
            return [substr($order, 1), 'DESC'];
        }
        return [null, null];
    }
}
