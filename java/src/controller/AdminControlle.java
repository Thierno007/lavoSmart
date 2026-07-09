package controller;

import Entity.ClientEntity;
import Entity.CommandeEntity;
import Entity.PrestationEnum;
import Entity.ServicesEntity;
import Entity.StatutEnum;
import Service.ClientService;
import Service.CommandeService;
import View.AdminView;

public class AdminControlle {

    public static ClientEntity creatClient(String tel){
        ClientEntity c = ClientService.getClientByTel(tel);
        if (c != null) {
            System.out.println("Client trouvé : " + c.getNom());
        } else {
            System.out.println("Client non trouvé.");
            c = AdminView.saisieClient(tel);
            ClientService.addClient(c);
        }
       return c;
    }

    public static ServicesEntity CreatService(PrestationEnum[] prestations){
        PrestationEnum p = AdminView.selectEnum(prestations);
        double qte = AdminView.saisieDouble("le poid: ");
        ServicesEntity s = new ServicesEntity(p,qte);
        return s;
    }

    public static CommandeEntity CreatCommande(ClientEntity cl,PrestationEnum[] prestations){
        CommandeEntity c = new CommandeEntity(cl);
        boolean vrai=true;
        while (vrai) {
            ServicesEntity s = CreatService(prestations);
            c.addServices(s);
            String rep;
            do {
                rep = AdminView.saisieChaine("Voulez vous ajouter un service? (o/n): ");
                if (!"o".equalsIgnoreCase(rep) && !"n".equalsIgnoreCase(rep)) {
                    System.out.println("Reponse invalide, entrez 'o' ou 'n'.");
                }
            } while (!"o".equalsIgnoreCase(rep) && !"n".equalsIgnoreCase(rep));

            if ("n".equalsIgnoreCase(rep)) {
                vrai=false;
            }
        }
        return c;
    }

    public static void passerUneCommande(){
        var prestations=PrestationEnum.getAllPrestationEnum();
        String tel = AdminView.saisieChaine("Entrez le numero de telephone du client : ");
        var cl = AdminControlle.creatClient(tel);
        var c = AdminControlle.CreatCommande(cl,prestations);
        CommandeService.addCommande(c);
    }

    public static void afficherLesCommande(){
        var commande=CommandeService.getAllCommandes();
        if (!commande.isEmpty()) {
            AdminView.afficherAllCommandes(commande);
        }else{
            System.out.println("pas de commande disponible!!!");
        }    
    }
    public static void traiteUneCommande(){
        var commande=CommandeService.getCommandeParStatue(StatutEnum.EN_COURS);
        if (!commande.isEmpty()) {
            var c = AdminView.selectionnerCommande(commande);
            if (c != null) {
                c.setStatut(StatutEnum.PRET);
                System.out.println(c);
            }
        }else{
            System.out.println("pas de commande disponible!!!");
        }    
    }

    public static void payerUneCommande(){
        var commande=CommandeService.getCommandeParStatue(StatutEnum.PRET);
        if (!commande.isEmpty()) {
            var c = AdminView.selectionnerCommande(commande);
            if (c != null) {
                c.setStatut(StatutEnum.PAYEE);
                System.out.println("le prix est : "+c.getMontantTotal());
            }
        }else{
            System.out.println("pas de commande disponible!!!");
        }    
    }


}