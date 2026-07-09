<?php
namespace App\Repository;

use App\Core\Repository;
use App\Entity\CommandeEntity;

class CommandeRepository extends Repository
{
    public function __construct()
    {
        parent::__construct();
        $this->tableName = "commandes";
        $this->classeName = "App\\Entity\\CommandeEntity";
    }

    public function insert(CommandeEntity $commande): int
    {
        try {
            $this->openConnexion();
            $sql = "INSERT INTO " . $this->tableName . " (date, statut, client_id, montant_total) VALUES (:date, :statut, :client_id, :montant_total) RETURNING id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':date' => $commande->getDate()->format('Y-m-d H:i:s'),
                ':statut' => $commande->getStatut()->value,
                ':client_id' => $commande->getClient()?->getId(),
                ':montant_total' => $commande->getMontantTotal(),
            ]);
            $id = (int) $stmt->fetchColumn();
            $this->closeConnexion();
            return $id;
        } catch (\PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            return 0;
        }
    }

    /**
     * La colonne client_id ne correspond a aucune propriete directe de CommandeEntity
     * (qui a une propriete "client" de type ClientEntity, pas un simple id),
     * donc on complete l'hydratation generique du parent en chargeant le client lie.
     */
    protected function hydrate(array $row): object
    {
        $commande = parent::hydrate($row);

        if (isset($row['client_id'])) {
            $clientRepository = new ClientRepository();
            $client = $clientRepository->selectById((int) $row['client_id']);
            if ($client !== null) {
                $refProp = new \ReflectionProperty($commande, 'client');
                $refProp->setAccessible(true);
                $refProp->setValue($commande, $client);
            }
        }

        return $commande;
    }
}