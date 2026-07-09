<?php

namespace App\Entity;

enum PrestationEnum: string
{
    case LAVAGE = 'LAVAGE';
    case SECHAGE = 'SECHAGE';
    case REPASSAGE = 'REPASSAGE';
    case NETTOYAGE_A_SECS = 'NETTOYAGE_A_SECS';

    public static function getAllPrestationEnum(): array
    {
        return self::cases();
    }
}
