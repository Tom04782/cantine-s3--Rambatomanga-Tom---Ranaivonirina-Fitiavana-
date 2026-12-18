<?php

declare(strict_types=1);

namespace App;

final class R6_Remise
{
    public const SEUIL_GRAND_GROUPE = 100;

    public static function appliquer(int $montant, int $repas): int
    {
        if ($repas >= self::SEUIL_GRAND_GROUPE) {
            return $montant - intdiv($montant * 10, 100);
        }

        return $montant;
    }
}
