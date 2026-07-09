<?php

namespace App\Entity;

use DateTime;

class CommandeEntity
{
    private static int $cpt = 0;

    private int $id;
    private DateTime $date;
    private StatutEnum $statut;
    private ?ClientEntity $client;
    /** @var ServicesEntity[] */
    private array $services = [];

    public function __construct(?ClientEntity $client = null)
    {
        $this->client = $client;
        $this->id = ++self::$cpt;
        $this->statut = StatutEnum::EN_COURS;
        $this->date = new DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getDate(): DateTime
    {
        return $this->date;
    }

    public function getStatut(): StatutEnum
    {
        return $this->statut;
    }

    public function setStatut(StatutEnum $statut): void
    {
        $this->statut = $statut;
    }

    public function getClient(): ?ClientEntity
    {
        return $this->client;
    }

    public function setClient(ClientEntity $client): void
    {
        $this->client = $client;
    }

    /** @return ServicesEntity[] */
    public function getServices(): array
    {
        return $this->services;
    }

    public function addServices(ServicesEntity $ligne): void
    {
        $this->services[] = $ligne;
    }

    public function getMontantTotal(): float
    {
        $p = 0.0;
        foreach ($this->services as $s) {
            $p += $s->getPrix();
        }
        return $p;
    }

    public function __toString(): string
    {
        $client = $this->client !== null ? (string) $this->client : 'null';
        return "CommandeEntity [id={$this->id}, date=" . $this->date->format('Y-m-d H:i:s')
            . ", montantTotal={$this->getMontantTotal()}, statut={$this->statut->value}, client={$client}]";
    }
}
