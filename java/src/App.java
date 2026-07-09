import View.AdminView;
import controller.AdminControlle;

public class App {

    public static void main(String[] args) throws Exception {
        int choix;
        do {
            choix = AdminView.menuAdmin();
            switch (choix) {
                case 1:
                    AdminControlle.passerUneCommande();
                    break;
                case 2:
                    AdminControlle.afficherLesCommande();
                    break;
                case 3:
                    AdminControlle.traiteUneCommande();
                    break;
                case 4:
                    AdminControlle.payerUneCommande();
                    break;
                case 5:
                    System.out.println("Quitter");
                    break;
                default:
                    System.out.println("Choix invalide");
            }

        } while (choix != 5);
    }
}