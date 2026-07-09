package Service;

import Entity.ClientEntity;
import java.util.ArrayList;

public final class ClientService {
    private ClientService() {
    }

    public static ArrayList<ClientEntity> clients = new ArrayList<>();

    public static void addClient(ClientEntity client) {
        clients.add(client);
    }
    public static void initialize() {
        clients.add(new ClientEntity("John", "Doe", "1234567890"));
        clients.add(new ClientEntity("Jane", "Smith", "0987654321"));
        clients.add(new ClientEntity("Bob", "Johnson", "1122334455"));
        clients.add(new ClientEntity("Alice", "Williams", "5566778899"));
    }
    public static ClientEntity getClientByTel(String telephone) {
        for (ClientEntity client : clients) {
            if (client.getTelephone().equals(telephone)) {
                return client;
            }
        }
        return null;
    }
}
