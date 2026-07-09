<?php

namespace App\entity;
class ClientEntity
{
    private static int $idCounter = 0;

    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    /** @var CommandeEntity[] */
    private array $commandes = [];

    public function __construct(string $nom, string $prenom, string $telephone)
    {
        $this->id = self::$idCounter++;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): void
    {
        $this->telephone = $telephone;
    }

    /** @return CommandeEntity[] */
    public function getCommandes(): array
    {
        return $this->commandes;
    }

    public function addCommandes(CommandeEntity $commande): void
    {
        $this->commandes[] = $commande;
    }

    public function __toString(): string
    {
        return "ClientEntity [id={$this->id}, nom={$this->nom}, prenom={$this->prenom}, telephone={$this->telephone}]";
    }
}
