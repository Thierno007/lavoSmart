<?php
namespace App\Repository;

use App\Core\Repository;
use App\Entity\ServicesEntity;

class ServiceRepository extends Repository
{
    public function __construct()
    {
        parent::__construct();
        $this->tableName = "services";
        $this->classeName = "App\\Entity\\ServicesEntity";
    }

    public function insert(ServicesEntity $service, int $commandeId): int
    {
        try {
            $this->openConnexion();
            $sql = "INSERT INTO " . $this->tableName . " (prestation, qte, prix, commande_id) VALUES (:prestation, :qte, :prix, :commande_id) RETURNING id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':prestation' => $service->getPrestation()->value,
                ':qte' => $service->getQte(),
                ':prix' => $service->getPrix(),
                ':commande_id' => $commandeId,
            ]);
            $id = (int) $stmt->fetchColumn();
            $this->closeConnexion();
            return $id;
        } catch (\PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            return 0;
        }
    }

    public function selectByCommandeId(int $commandeId): array
    {
        try {
            $this->openConnexion();
            $sql = "SELECT * FROM " . $this->tableName . " WHERE commande_id = :commande_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':commande_id' => $commandeId]);
            $result = $stmt->fetchAll(\PDO::FETCH_CLASS, $this->classeName, [], \PDO::FETCH_PROPS_LATE);
            $this->closeConnexion();
            return $result;
        } catch (\PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            return [];
        }
    }
}
