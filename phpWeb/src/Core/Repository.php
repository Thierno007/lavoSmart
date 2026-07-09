<?php
namespace App\Core;

abstract class Repository
{
    protected \PDO|null $pdo = null;
    protected string $tableName;
    protected string $classeName;

    protected function __construct()
    {
    }

    protected function openConnexion(): void
    {
        $hote = "127.0.0.1";
        $port = "8889";
        $userMysql = "root";
        $passwordMysql = "root";
        $bdName = "gestion_commerciale_glrsb_2026";
        try {
            if ($this->pdo === null) {
                $this->pdo = new \PDO("mysql:host=$hote;port=$port;dbname=$bdName", $userMysql, $passwordMysql);
            }
        } catch (\PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }

    protected function closeConnexion()
    {
        $this->pdo = null;
    }

    public function selectAll(): array
    {
        try {
            $this->openConnexion();
            $sql = "SELECT * FROM " . $this->tableName;
            $stm = $this->pdo->prepare($sql);
            $stm->execute();
            $rows = $stm->fetchAll(\PDO::FETCH_ASSOC);
            $this->closeConnexion();
            return array_map(fn(array $row) => $this->hydrate($row), $rows);
        } catch (\PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            return [];
        }
    }

    public function selectById(int $id): object|null
    {
        try {
            $this->openConnexion();
            $sql = "SELECT * FROM " . $this->tableName . " c WHERE c.id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([":id" => $id]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            $this->closeConnexion();
            return $row !== false ? $this->hydrate($row) : null;
        } catch (\PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            return null;
        }
    }

    /**
     * Transforme une ligne SQL brute (tableau associatif) en objet entite,
     * sans passer par le constructeur (evite les erreurs d'arguments manquants),
     * et convertit automatiquement les enums / DateTime selon le type declare
     * de chaque propriete.
     */
    protected function hydrate(array $row): object
    {
        $reflClasse = new \ReflectionClass($this->classeName);
        $objet = $reflClasse->newInstanceWithoutConstructor();

        foreach ($row as $colonne => $valeur) {
            $propriete = $this->toCamelCase($colonne);
            if (!$reflClasse->hasProperty($propriete)) {
                continue;
            }
            $refProp = $reflClasse->getProperty($propriete);
            $refProp->setAccessible(true);
            $refProp->setValue($objet, $this->convertirValeur($refProp, $valeur));
        }

        return $objet;
    }

    private function convertirValeur(\ReflectionProperty $refProp, mixed $valeur): mixed
    {
        if ($valeur === null) {
            return null;
        }

        $type = $refProp->getType();
        if (!$type instanceof \ReflectionNamedType || $type->isBuiltin()) {
            return $valeur;
        }

        $typeName = $type->getName();

        if (enum_exists($typeName)) {
            return $typeName::from($valeur);
        }

        if ($typeName === \DateTime::class || $typeName === \DateTimeImmutable::class) {
            return new $typeName($valeur);
        }

        return $valeur;
    }

    private function toCamelCase(string $colonne): string
    {
        return lcfirst(str_replace('_', '', ucwords($colonne, '_')));
    }
}