package Entity;

import java.util.ArrayList;


public class ClientEntity {
    private int id;
    private String nom;
    private String prenom;
    private String telephone;
    private ArrayList<CommandeEntity> commandes = new ArrayList<CommandeEntity>();
    private static int idCounter;

    public ClientEntity(String nom, String prenom, String telephone) {
        this.id = idCounter++;
        this.nom = nom;
        this.prenom = prenom;
        this.telephone = telephone;
    }

    public int getId() {
        return id;
    }
    public void setId(int id) {
        this.id = id;
    }
    public String getNom() {
        return nom;
    }
    public void setNom(String nom) {
        this.nom = nom;
    }
    public String getPrenom() {
        return prenom;
    }
    public void setPrenom(String prenom) {
        this.prenom = prenom;
    }
    public String getTelephone() {
        return telephone;
    }
    public void setTelephone(String telephone) {
        this.telephone = telephone;
    }

    public ArrayList<CommandeEntity> getCommandes() {
        return commandes;
    }
    public void addCommandes(CommandeEntity commande) {
        this.commandes.add(commande);
    }

    @Override
    public String toString() {
        return "ClientEntity [id=" + id + ", nom=" + nom + ", prenom=" + prenom + ", telephone=" + telephone + "]";
    }

}
