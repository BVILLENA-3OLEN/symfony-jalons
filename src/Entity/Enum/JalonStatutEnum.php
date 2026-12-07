<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum JalonStatutEnum: string
{
    case A_FAIRE = 'À faire';
    case EN_COURS = 'En cours';
    case TERMINE = 'Terminé';
}
