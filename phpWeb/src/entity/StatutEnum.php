<?php

namespace App\entity;
enum StatutEnum: string
{
    case EN_COURS = 'EN_COURS';
    case PRET = 'PRET';
    case PAYEE = 'PAYEE';
}
