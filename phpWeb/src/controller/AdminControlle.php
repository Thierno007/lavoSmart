<?php

namespace App\controller;

use App\Core\Controller;
use App\Entity\ClientEntity;
use App\Entity\CommandeEntity;
use App\Entity\PrestationEnum;
use App\Entity\ServicesEntity;
use App\Entity\StatutEnum;
use App\Service\ClientService;
use App\Service\CommandeService;
use App\Service\ServiceService;

class AdminControlle extends Controller
{
    public static function dashboard(): void
    {
        $commandes = CommandeService::listerCommandes();
        $enCours = CommandeService::getCommandeParStatue(StatutEnum::EN_COURS);
        $pretes = CommandeService::getCommandeParStatue(StatutEnum::PRET);

        (new self())->render('dashboard.php', [
            'totalCommandes' => count($commandes),
            'nbEnCours' => count($enCours),
            'nbPretes' => count($pretes),
        ]);
    }

    public static function listerCommandes(): void
    {
        $commandes = CommandeService::listerCommandes();
        (new self())->render('commandes.php', ['commandes' => $commandes]);
    }

    public static function formulaireCommande(): void
    {
        $clients = ClientService::listerClients();
        $prestations = PrestationEnum::getAllPrestationEnum();
        (new self())->render('nouvelle-commande.php', [
            'clients' => $clients,
            'prestations' => $prestations,
        ]);
    }

    public static function creerCommande(): void
    {
        $telephone = trim($_POST['telephone'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');

        $client = ClientService::getClientByTel($telephone);
        if ($client === null) {
            ClientService::ajouterClient(new ClientEntity($nom, $prenom, $telephone));
            $client = ClientService::getClientByTel($telephone);
        }

        $commande = new CommandeEntity($client);
        CommandeService::ajouterCommande($commande);

        // Recupere l'id de la commande qu'on vient de creer
        $commandes = CommandeService::listerCommandes();
        $derniere = end($commandes);
        $commandeId = $derniere?->getId() ?? 0;

        $prestationsChoisies = $_POST['prestation'] ?? [];
        $quantites = $_POST['qte'] ?? [];

        foreach ($prestationsChoisies as $i => $prestationValue) {
            $qte = (float) ($quantites[$i] ?? 0);
            if ($qte <= 0) {
                continue;
            }
            $service = new ServicesEntity(PrestationEnum::from($prestationValue), $qte);
            ServiceService::ajouterService($service, $commandeId);
        }

        (new self())->redirectUrl('index.php?action=commandes');
    }

    public static function traiterCommande(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $commande = CommandeService::getCommandeById($id);
        if ($commande !== null) {
            $commande->setStatut(StatutEnum::PRET);
            CommandeService::ajouterCommande($commande);
        }
        (new self())->redirectUrl('index.php?action=commandes');
    }

    public static function payerCommande(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $commande = CommandeService::getCommandeById($id);
        if ($commande !== null) {
            $commande->setStatut(StatutEnum::PAYEE);
            CommandeService::ajouterCommande($commande);
        }
        (new self())->redirectUrl('index.php?action=commandes');
    }
}
