<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

final class R3_Delai
{
    public const DELAI_MIN_JOURS = 2;

    public static function verifier(DateTimeImmutable $dateJour, DateTimeImmutable $debut): ?string
    {
        $ecart = R2_Dates::ecartJours($dateJour, $debut);
        if ($ecart < self::DELAI_MIN_JOURS) {
            return 'R3 : le premier jour doit tomber au moins 2 jours après la date du jour.';
        }

        return null;
    }
}
