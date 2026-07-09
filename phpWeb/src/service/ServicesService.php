<?php

namespace App\Service;

use Entity\ServicesEntity;

final class ServicesService
{
    private function __construct()
    {
    }

    /** @var ServicesEntity[] */
    private static array $services = [];

    public static function addService(ServicesEntity $service): void
    {
        self::$services[] = $service;
    }
}
