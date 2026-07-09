package Service;

import Entity.ServicesEntity;
import java.util.ArrayList;

public final class ServicesService {
    private ServicesService() {
    }
    private static ArrayList<ServicesEntity> services = new ArrayList<>();

    public static void addService(ServicesEntity service) {
        services.add(service);
    }
    

    
}
