package Entity;

public class ServicesEntity {
    private PrestationEnum prestation;
    private double qte;
    private double prix;
    
    public ServicesEntity(PrestationEnum prestation, double qte) {
        this.prestation = prestation;
        this.qte = qte;
    }

    public PrestationEnum getPrestation() {
        return prestation;
    }
    public void setPrestation(PrestationEnum prestation) {
        this.prestation = prestation;
    }
    public double getQte() {
        return qte;
    }
    public void setQte(double qte) {
        this.qte = qte;
    }

    public double getPrix(){
        double prix = 0;
        switch (prestation) {
            case LAVAGE:
                prix = 300.0 * qte;
                break;
            case SECHAGE:
                prix = 500.0 * qte;
                break;
            case REPASSAGE:
                prix = 700.0 * qte;
                break;
            case NETTOYAGE_A_SECS:
                prix = 1000.0 * qte;
                break;
            }
        return prix;
    }
    
}
