<?php
namespace App\Service;

use App\Entity\ServicesEntity;
use App\Repository\ServiceRepository;

final class ServiceService
{
    private function __construct()
    {
        throw new \Exception('Not implemented');
    }

    public static function ajouterService(ServicesEntity $service, int $commandeId): bool
    {
        $serviceRepository = new ServiceRepository();
        return $serviceRepository->insert($service, $commandeId) > 0;
    }

    public static function listerServicesParCommande(int $commandeId): array
    {
        $serviceRepository = new ServiceRepository();
        return $serviceRepository->selectByCommandeId($commandeId);
    }
}
