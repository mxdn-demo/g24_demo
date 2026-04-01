<?php

namespace App\Helper;

interface IntegrationInterface
{
    public function getType();
    public function getCode();
    public function getName();

    public function check(): bool;

    public function fillData($data);

    public function getMileageEngineHoursData($externalObjectId, $startDate, $endDate);
    public function checkWithoutAuth(): bool;

    public function getDrivers($query = null, $pageIndex = null, $pageSize = null);
}
