package Entity;

public enum PrestationEnum {
    LAVAGE,SECHAGE,REPASSAGE,NETTOYAGE_A_SECS;
    
    public static PrestationEnum[] getAllPrestationEnum() {
      return PrestationEnum.values();
    }
}
