<?php
namespace App\Service;

use App\Entity\CommandeEntity;
use App\Entity\StatutEnum;
use App\Repository\CommandeRepository;

final class CommandeService
{
    private function __construct()
    {
        throw new \Exception('Not implemented');
    }

    public static function ajouterCommande(CommandeEntity $commande): bool
    {
        $commandeRepository = new CommandeRepository();
        return $commandeRepository->insert($commande) > 0;
    }

    public static function listerCommandes(): array
    {
        $commandeRepository = new CommandeRepository();
        return $commandeRepository->selectAll();
    }

    public static function getCommandeById(int $id): ?object
    {
        $commandeRepository = new CommandeRepository();
        return $commandeRepository->selectById($id);
    }

    public static function getCommandeParStatue(StatutEnum $statut): array
    {
        $commandeRepository = new CommandeRepository();
        $resultat = [];
        foreach ($commandeRepository->selectAll() as $commande) {
            if ($commande->getStatut() === $statut) {
                $resultat[] = $commande;
            }
        }
        return $resultat;
    }
}
