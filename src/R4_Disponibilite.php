<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

final class R4_Disponibilite
{
    public const CAPACITE_MAX_JOUR = 120;

    public static function couvertsReservesPourJour(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    public static function verifier(
        PDO $pdo,
        DateTimeImmutable $debut,
        DateTimeImmutable $fin,
        int $couvertsDemandes
    ): ?string {
        $courant = $debut;

        while ($courant <= $fin) {
            $jourTexte = $courant->format('Y-m-d');
            $dejaReserves = self::couvertsReservesPourJour($pdo, $jourTexte);

            if ($dejaReserves + $couvertsDemandes > self::CAPACITE_MAX_JOUR) {
                return sprintf(
                    'R4 : capacité dépassée le %s (%d déjà réservés + %d demandés > %d couverts).',
                    $jourTexte,
                    $dejaReserves,
                    $couvertsDemandes,
                    self::CAPACITE_MAX_JOUR
                );
            }

            $courant = $courant->modify('+1 day');
        }

        return null;
    }
}
