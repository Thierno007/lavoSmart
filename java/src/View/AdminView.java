package View;

import Entity.ClientEntity;
import Entity.PrestationEnum;
import Entity.ServicesEntity;
import Entity.StatutEnum;
import java.util.ArrayList;
import java.util.Scanner;

public final class AdminView {
    private AdminView() {
    }

    public static String saisieChaine(String message) {
        do {
            System.out.print(message);
            String input = System.console().readLine();
            if (input != null && !input.trim().isEmpty()) {
                return input.trim();
            }
        } while (true);
    }

    public static int menuAdmin() {
        System.out.println("=== Menu Administrateur ===");
        System.out.println("1. Creer une commande");
        System.out.println("2. Afficher les commandes");
        System.out.println("3. Traite une commande");
        System.out.println("4. payer une Commande");
        System.out.println("5. Quitter");
        return Integer.parseInt(saisieChaine("Entrez votre choix : "));
    }

    public static ClientEntity saisieClient(String tel) {
        String nom = saisieChaine("Entrez le nom du client : ");
        String prenom = saisieChaine("Entrez le prenom du client : ");
        return new ClientEntity(nom, prenom, tel);
    }

    public static double saisieDouble(String message) {
        do {
            System.out.print(message);
            String input = System.console().readLine();
            try {
                return Double.parseDouble(input);
            } catch (NumberFormatException e) {
                System.out.println("Veuillez entrer un nombre valide.");
            }
        } while (true);
    }

    public static PrestationEnum saisiePrestations() {
        PrestationEnum[] prestations = PrestationEnum.values();
        int choix;
        do {
            for (int i = 0; i < prestations.length; i++) {
                System.out.println((i + 1) + ". " + prestations[i]);
            }
            choix = Integer.parseInt(saisieChaine("Entrez le numero de la prestation : ")) - 1;
            if (choix < 0 || choix >= prestations.length) {
                System.out.println("Choix invalide. Veuillez reessayer.");
            }
        } while (choix < 0 || choix >= prestations.length);
        return prestations[choix];
    }

    public static ServicesEntity saisieService() {
        double qte = saisieDouble("Entrez la quantite : ");
        PrestationEnum prestations = saisiePrestations();
        return new ServicesEntity(prestations, qte);
    }

    public static Entity.CommandeEntity selectionnerCommande(ArrayList<Entity.CommandeEntity> commandes) {
        if (commandes.isEmpty()) {
            System.out.println("Aucune commande disponible.");
            return null;
        }
        for (int i = 0; i < commandes.size(); i++) {
            System.out.println((i + 1) + ". " + commandes.get(i));
        }
        int choix = Integer.parseInt(saisieChaine("Entrez le numero de la commande : ")) - 1;
        if (choix >= 0 && choix < commandes.size()) {
            return commandes.get(choix);
        }
        return null;
    }

    public static StatutEnum selectionnerStatut() {
        StatutEnum[] statuts = StatutEnum.values();
        int choix;
        do {
            for (int i = 0; i < statuts.length; i++) {
                System.out.println((i + 1) + ". " + statuts[i]);
            }
            choix = Integer.parseInt(saisieChaine("Entrez le numero du statut : ")) - 1;
            if (choix < 0 || choix >= statuts.length) {
                System.out.println("Choix invalide. Veuillez reessayer.");
            }
        } while (choix < 0 || choix >= statuts.length);
        return statuts[choix];
    }

    public static void afficherAllCommandes(ArrayList<Entity.CommandeEntity> commandes) {
        if (commandes.isEmpty()) {
            System.out.println("Aucune commande disponible.");
        } else {
            for (Entity.CommandeEntity commande : commandes) {
                System.out.println(commande);
            }
        }
    }

    public static PrestationEnum selectEnum(PrestationEnum[] prestations) {
        Scanner scanner = new Scanner(System.in);
        
        System.out.println("Choisissez une prestation :");
        for (int i = 0; i < prestations.length; i++) {
            System.out.println((i + 1) + ". " + prestations[i]);
        }
        
        int choix = -1;
        while (choix < 1 || choix > prestations.length) {
            System.out.print("Votre choix (1-" + prestations.length + ") : ");
            if (scanner.hasNextInt()) {
                choix = scanner.nextInt();
            } else {
                scanner.next(); 
            }
            if (choix < 1 || choix > prestations.length) {
                System.out.println("Choix invalide, réessayez.");
            }
        }
        
        return prestations[choix - 1];
    }
}