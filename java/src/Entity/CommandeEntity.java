package Entity;

import java.time.LocalDateTime;
import java.util.ArrayList;

public class CommandeEntity {
    private int id;
    private LocalDateTime date = LocalDateTime.now();
    private StatutEnum statut;
    private ClientEntity client;
    private double montantTotal;
    private ArrayList<ServicesEntity> services = new ArrayList<>();
    private static int cpt;

    public CommandeEntity(ClientEntity client) {
        this.client = client;
        this.id = ++cpt;
        this.statut=StatutEnum.EN_COURS;
    }

    public CommandeEntity() {
        this.id = ++cpt;
        this.statut=StatutEnum.EN_COURS;
    }

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public LocalDateTime getDate() {
        return date;
    }


    public StatutEnum getStatut() {
        return statut;
    }

    public void setStatut(StatutEnum statut) {
        this.statut = statut;
    }

    public ClientEntity getClient() {
        return client;
    }

    public void setClient(ClientEntity client) {
        this.client = client;
    }


    public ArrayList<ServicesEntity> getServices() {
        return services;
    }

    public void addServices(ServicesEntity ligne) {
        this.services.add(ligne);
    }

    public double getMontantTotal() {
        double p = 0;
        for(ServicesEntity s : this.services){
            p += s.getPrix();
        }
        return p;
    }

    public void setMontantTotal(double montantTotal) {
        this.montantTotal = montantTotal;
    }

    @Override
    public String toString() {
        return "CommandeEntity [id=" + id + ", date=" + date + ", montantTotal=" + getMontantTotal() + ", statut=" + statut + ", client=" + client + "]";
    }
}