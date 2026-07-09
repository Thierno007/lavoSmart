<?php

namespace App;

use App\controller\AdminControlle;

class Router
{
    public static function run(): void
    {
        $action = $_GET['action'] ?? 'dashboard';

        switch ($action) {
            case 'dashboard':
                AdminControlle::dashboard();
                break;

            case 'commandes':
                AdminControlle::listerCommandes();
                break;

            case 'nouvelle-commande':
                AdminControlle::formulaireCommande();
                break;

            case 'creer-commande':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    AdminControlle::creerCommande();
                } else {
                    http_response_code(405);
                    echo "Methode non autorisee";
                }
                break;

            case 'traiter-commande':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    AdminControlle::traiterCommande();
                } else {
                    http_response_code(405);
                    echo "Methode non autorisee";
                }
                break;

            case 'payer-commande':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    AdminControlle::payerCommande();
                } else {
                    http_response_code(405);
                    echo "Methode non autorisee";
                }
                break;

            default:
                http_response_code(404);
                echo "Page introuvable";
        }
    }
}
