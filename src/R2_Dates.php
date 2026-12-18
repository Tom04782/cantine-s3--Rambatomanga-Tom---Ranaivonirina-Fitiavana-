<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use DateTimeZone;

final class R2_Dates
{
    public const DUREE_MAX_JOURS = 5;

    public static function dateValide(string $texte): ?DateTimeImmutable
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $texte) !== 1) {
            return null;
        }

        $tz = new DateTimeZone('UTC');
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte, $tz);

        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }

    public static function ecartJours(DateTimeImmutable $debut, DateTimeImmutable $fin): int
    {
        return (int) $debut->diff($fin)->format('%r%a');
    }

    public static function verifier(string $dateDebutTexte, string $dateFinTexte, string $dateJourTexte): array
    {
        $debut = self::dateValide($dateDebutTexte);
        $fin = self::dateValide($dateFinTexte);

        if ($debut === null || $fin === null) {
            return [
                'erreur' => 'R2 : les dates doivent être valides et au format AAAA-MM-JJ.',
            ];
        }

        $dateJour = self::dateValide($dateJourTexte);
        if ($dateJour === null) {
            return [
                'erreur' => 'R2 : la date du jour doit être valide et au format AAAA-MM-JJ.',
            ];
        }

        $ecart = self::ecartJours($debut, $fin);
        if ($ecart < 0) {
            return [
                'erreur' => 'R2 : la date de fin ne peut pas être antérieure à la date de début.',
            ];
        }

        $nbJours = $ecart + 1;
        if ($nbJours > self::DUREE_MAX_JOURS) {
            return [
                'erreur' => 'R2 : la durée de la réservation ne peut pas dépasser 5 jours.',
            ];
        }

        return [
            'debut' => $debut,
            'fin' => $fin,
            'nb_jours' => $nbJours,
            'date_jour' => $dateJour,
        ];
    }
}
