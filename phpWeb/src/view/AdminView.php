<?php

namespace App\View;

use Entity\ClientEntity;
use Entity\PrestationEnum;
use Entity\ServicesEntity;
use Entity\StatutEnum;
use Entity\CommandeEntity;

final class AdminView
{
    private function __construct()
    {
    }

    public static function saisieChaine(string $message): string
    {
        do {
            echo $message;
            $input = fgets(STDIN);
            $input = $input === false ? '' : trim($input);
            if ($input !== '') {
                return $input;
            }
        } while (true);
    }

    public static function menuAdmin(): int
    {
        echo "=== Menu Administrateur ===\n";
        echo "1. Creer une commande\n";
        echo "2. Afficher les commandes\n";
        echo "3. Traite une commande\n";
        echo "4. payer une Commande\n";
        echo "5. Quitter\n";
        return (int) self::saisieChaine("Entrez votre choix : ");
    }

    public static function saisieClient(string $tel): ClientEntity
    {
        $nom = self::saisieChaine("Entrez le nom du client : ");
        $prenom = self::saisieChaine("Entrez le prenom du client : ");
        return new ClientEntity($nom, $prenom, $tel);
    }

    public static function saisieDouble(string $message): float
    {
        do {
            echo $message;
            $input = fgets(STDIN);
            $input = $input === false ? '' : trim($input);
            if (is_numeric($input)) {
                return (float) $input;
            }
            echo "Veuillez entrer un nombre valide.\n";
        } while (true);
    }

    /** @return PrestationEnum[] */
    public static function saisiePrestations(): PrestationEnum
    {
        $prestations = PrestationEnum::cases();
        do {
            foreach ($prestations as $i => $p) {
                echo ($i + 1) . ". " . $p->name . "\n";
            }
            $choix = (int) self::saisieChaine("Entrez le numero de la prestation : ") - 1;
            if ($choix < 0 || $choix >= count($prestations)) {
                echo "Choix invalide. Veuillez reessayer.\n";
            }
        } while ($choix < 0 || $choix >= count($prestations));
        return $prestations[$choix];
    }

    public static function saisieService(): ServicesEntity
    {
        $qte = self::saisieDouble("Entrez la quantite : ");
        $prestation = self::saisiePrestations();
        return new ServicesEntity($prestation, $qte);
    }

    /**
     * @param CommandeEntity[] $commandes
     */
    public static function selectionnerCommande(array $commandes): ?CommandeEntity
    {
        if (count($commandes) === 0) {
            echo "Aucune commande disponible.\n";
            return null;
        }
        foreach ($commandes as $i => $c) {
            echo ($i + 1) . ". " . $c . "\n";
        }
        $choix = (int) self::saisieChaine("Entrez le numero de la commande : ") - 1;
        if ($choix >= 0 && $choix < count($commandes)) {
            return $commandes[$choix];
        }
        return null;
    }

    public static function selectionnerStatut(): StatutEnum
    {
        $statuts = StatutEnum::cases();
        do {
            foreach ($statuts as $i => $s) {
                echo ($i + 1) . ". " . $s->name . "\n";
            }
            $choix = (int) self::saisieChaine("Entrez le numero du statut : ") - 1;
            if ($choix < 0 || $choix >= count($statuts)) {
                echo "Choix invalide. Veuillez reessayer.\n";
            }
        } while ($choix < 0 || $choix >= count($statuts));
        return $statuts[$choix];
    }

    /**
     * @param CommandeEntity[] $commandes
     */
    public static function afficherAllCommandes(array $commandes): void
    {
        if (count($commandes) === 0) {
            echo "Aucune commande disponible.\n";
        } else {
            foreach ($commandes as $commande) {
                echo $commande . "\n";
            }
        }
    }

    /**
     * @param PrestationEnum[] $prestations
     */
    public static function selectEnum(array $prestations): PrestationEnum
    {
        echo "Choisissez une prestation :\n";
        foreach ($prestations as $i => $p) {
            echo ($i + 1) . ". " . $p->name . "\n";
        }

        $choix = -1;
        while ($choix < 1 || $choix > count($prestations)) {
            echo "Votre choix (1-" . count($prestations) . ") : ";
            $input = fgets(STDIN);
            $input = $input === false ? '' : trim($input);
            if (ctype_digit($input)) {
                $choix = (int) $input;
            }
            if ($choix < 1 || $choix > count($prestations)) {
                echo "Choix invalide, réessayez.\n";
            }
        }

        return $prestations[$choix - 1];
    }
}
