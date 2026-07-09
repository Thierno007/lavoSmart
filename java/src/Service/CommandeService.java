package Service;

import Entity.CommandeEntity;
import Entity.StatutEnum;
import java.util.ArrayList;

public final class CommandeService {
    private CommandeService() {
    }

    private static ArrayList<CommandeEntity> commandes = new ArrayList<>();

    public static void addCommande(CommandeEntity commande) {
        commandes.add(commande);
    }

    public static ArrayList<CommandeEntity> getAllCommandes() {
        return commandes;
    }

    public static ArrayList<CommandeEntity> getCommandeParStatue(StatutEnum s){
        ArrayList<CommandeEntity> newCommande = new ArrayList<>();
        for(CommandeEntity c : commandes){
            if (s==c.getStatut()) {
                newCommande.add(c);
            }
        }
        return newCommande;
    }

}

