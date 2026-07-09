<?php

namespace App\Entity;

class ServicesEntity
{
    private PrestationEnum $prestation;
    private float $qte;

    public function __construct(PrestationEnum $prestation, float $qte)
    {
        $this->prestation = $prestation;
        $this->qte = $qte;
    }

    public function getPrestation(): PrestationEnum
    {
        return $this->prestation;
    }

    public function setPrestation(PrestationEnum $prestation): void
    {
        $this->prestation = $prestation;
    }

    public function getQte(): float
    {
        return $this->qte;
    }

    public function setQte(float $qte): void
    {
        $this->qte = $qte;
    }

    public function getPrix(): float
    {
        return match ($this->prestation) {
            PrestationEnum::LAVAGE => 300.0 * $this->qte,
            PrestationEnum::SECHAGE => 500.0 * $this->qte,
            PrestationEnum::REPASSAGE => 700.0 * $this->qte,
            PrestationEnum::NETTOYAGE_A_SECS => 1000.0 * $this->qte,
        };
    }
}
