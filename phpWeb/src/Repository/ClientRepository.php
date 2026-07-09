<?php
namespace App\Repository;

use App\Core\Repository;
use App\Entity\ClientEntity;

class ClientRepository extends Repository
{
    public function __construct()
    {
        parent::__construct();
        $this->tableName = "clients";
        $this->classeName = "App\\Entity\\ClientEntity";
    }

    public function insert(ClientEntity $cl): int
    {
        try {
            $this->openConnexion();
            $sql = "INSERT INTO " . $this->tableName . " (nom, prenom, telephone) VALUES (:nom, :prenom, :telephone) RETURNING id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $cl->getNom(),
                ':prenom' => $cl->getPrenom(),
                ':telephone' => $cl->getTelephone(),
            ]);
            $id = (int) $stmt->fetchColumn();
            $this->closeConnexion();
            return $id;
        } catch (\PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            return 0;
        }
    }
}
