<?php
namespace App\Service;

use App\Entity\ClientEntity;
use App\Repository\ClientRepository;

final class ClientService
{
    private function __construct()
    {
        throw new \Exception('Not implemented');
    }

    public static function ajouterClient(ClientEntity $client): bool
    {
        $clientRepository = new ClientRepository();
        return $clientRepository->insert($client) > 0;
    }

    public static function listerClients(): array
    {
        $clientRepository = new ClientRepository();
        return $clientRepository->selectAll();
    }

    public static function getClientById(int $id): ?object
    {
        $clientRepository = new ClientRepository();
        return $clientRepository->selectById($id);
    }

    public static function getClientByTel(string $telephone): ?object
    {
        $clientRepository = new ClientRepository();
        foreach ($clientRepository->selectAll() as $client) {
            if ($client->getTelephone() === $telephone) {
                return $client;
            }
        }
        return null;
    }
}
