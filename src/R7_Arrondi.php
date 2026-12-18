<?php

declare(strict_types=1);

namespace App;

final class R7_Arrondi
{
    public static function appliquer(int $montant): int
    {
        return intdiv($montant + 99, 100) * 100;
    }

    public static function formaterAriary(int $montant): string
    {
        return number_format($montant, 0, '', ' ') . ' Ar';
    }
}
