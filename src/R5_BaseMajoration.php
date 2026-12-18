<?php

declare(strict_types=1);

namespace App;

final class R5_BaseMajoration
{
    public const DELAI_EXPRESS_MAX = 4;

    public static function calculer(int $repas, int $prixCouvert, int $ecartJours): int
    {
        $montant = $repas * $prixCouvert;

        if ($ecartJours >= 2 && $ecartJours <= self::DELAI_EXPRESS_MAX) {
            $montant += intdiv($montant * 10, 100);
        }

        return $montant;
    }
}
