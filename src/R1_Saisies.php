<?php

declare(strict_types=1);

namespace App;

use PDO;

final class R1_Saisies
{
    public const COUVERTS_MIN = 1;
    public const COUVERTS_MAX = 50;

    public static function verifier(PDO $pdo, array $donnees): array
    {
        $client = trim((string) ($donnees['client'] ?? ''));
        $longueurClient = mb_strlen($client, 'UTF-8');
        if ($longueurClient < 1 || $longueurClient > 40) {
            return [
                'erreur' => 'R1 : le nom du client doit contenir entre 1 et 40 caractères.',
            ];
        }

        $couvertsTexte = trim((string) ($donnees['couverts'] ?? ''));
        if ($couvertsTexte === '' || !ctype_digit($couvertsTexte)) {
            return [
                'erreur' => 'R1 : le nombre de couverts par jour doit être un entier entre 1 et 50.',
            ];
        }

        $couverts = (int) $couvertsTexte;
        if ($couverts < self::COUVERTS_MIN || $couverts > self::COUVERTS_MAX) {
            return [
                'erreur' => 'R1 : le nombre de couverts par jour doit être compris entre 1 et 50.',
            ];
        }

        $menu = trim((string) ($donnees['menu'] ?? ''));
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        $prix = $stmt->fetchColumn();

        if ($prix === false) {
            return [
                'erreur' => 'R1 : le menu sélectionné est inconnu.',
            ];
        }

        return [
            'client' => $client,
            'menu' => $menu,
            'couverts' => $couverts,
            'prix_couvert' => (int) $prix,
        ];
    }
}
