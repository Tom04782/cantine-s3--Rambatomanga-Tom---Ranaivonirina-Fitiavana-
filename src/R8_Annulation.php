<?php

declare(strict_types=1);

namespace App;

use PDO;

final class R8_Annulation
{
    public static function annuler(PDO $pdo, string $idTexte, string $dateJourTexte): array
    {
        if ($idTexte === '' || !ctype_digit($idTexte)) {
            return [
                'succes' => false,
                'message' => 'R8 : numéro de réservation invalide.',
            ];
        }

        $id = (int) $idTexte;
        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return [
                'succes' => false,
                'message' => "R8 : réservation n° $id inconnue.",
            ];
        }

        if ($reservation['statut'] === 'annulee') {
            return [
                'succes' => false,
                'message' => "R8 : la réservation n° $id est déjà annulée.",
            ];
        }

        $dateJour = R2_Dates::dateValide($dateJourTexte);
        if ($dateJour === null) {
            return [
                'succes' => false,
                'message' => 'R8 : la date du jour doit être valide et au format AAAA-MM-JJ.',
            ];
        }

        $dateDebut = R2_Dates::dateValide((string) $reservation['date_debut']);
        if ($dateDebut === null) {
            return [
                'succes' => false,
                'message' => "R8 : date de début invalide pour la réservation n° $id.",
            ];
        }

        $ecart = R2_Dates::ecartJours($dateJour, $dateDebut);
        if ($ecart < 0) {
            return [
                'succes' => false,
                'message' => "R8 : impossible d'annuler la réservation n° $id car elle a déjà commencé.",
            ];
        }

        if ($ecart >= 7) {
            $taux = 100;
        } elseif ($ecart >= 3) {
            $taux = 50;
        } else {
            $taux = 0;
        }

        $remboursement = intdiv((int) $reservation['montant'] * $taux, 100);

        $update = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee',
                 date_annulation = :date_annulation,
                 remboursement = :remboursement
             WHERE id = :id"
        );
        $update->execute([
            ':date_annulation' => $dateJour->format('Y-m-d'),
            ':remboursement' => $remboursement,
            ':id' => $id,
        ]);

        $remboursementFormate = R7_Arrondi::formaterAriary($remboursement);

        return [
            'succes' => true,
            'message' => "Réservation n° $id annulée : remboursement $remboursementFormate ($taux %).",
            'remboursement' => $remboursement,
            'taux' => $taux,
        ];
    }
}
