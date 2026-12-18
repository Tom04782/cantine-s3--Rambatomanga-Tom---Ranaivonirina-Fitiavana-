<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

final class B1_Chevauchement
{
    public static function verifier(
        PDO $pdo,
        string $client,
        DateTimeImmutable $debut,
        DateTimeImmutable $fin
    ): ?string {
        $stmt = $pdo->prepare(
            "SELECT client
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :date_fin
               AND date_fin >= :date_debut"
        );
        $stmt->execute([
            ':date_debut' => $debut->format('Y-m-d'),
            ':date_fin' => $fin->format('Y-m-d'),
        ]);

        $clientNormalise = mb_strtolower($client, 'UTF-8');
        foreach ($stmt->fetchAll() as $ligne) {
            if (mb_strtolower(trim((string) $ligne['client']), 'UTF-8') === $clientNormalise) {
                return "B1 : le client « $client » a déjà une réservation confirmée qui chevauche cette période.";
            }
        }

        return null;
    }
}
