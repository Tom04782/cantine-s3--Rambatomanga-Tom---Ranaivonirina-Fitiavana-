<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\B1_Chevauchement;
use App\Database;
use App\R1_Saisies;
use App\R2_Dates;
use App\R3_Delai;
use App\R4_Disponibilite;
use App\R5_BaseMajoration;
use App\R6_Remise;
use App\R7_Arrondi;
use App\R8_Annulation;

Flight::set('flight.views.path', __DIR__ . '/../views');

function afficherAccueil(
    PDO $pdo,
    ?string $message = null,
    string $type = 'succes',
    array $saisie = [],
    string $dateJour = '2026-03-02'
): void {
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

Flight::route('GET /', function () {
    $pdo = Database::connexion();
    afficherAccueil($pdo);
});

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $dateJourTexte = trim((string) ($donnees['date_jour'] ?? '2026-03-02'));
    if ($dateJourTexte === '') {
        $dateJourTexte = '2026-03-02';
    }

    $saisie = [
        'client' => (string) ($donnees['client'] ?? ''),
        'menu' => (string) ($donnees['menu'] ?? ''),
        'couverts' => (string) ($donnees['couverts'] ?? ''),
        'date_debut' => (string) ($donnees['date_debut'] ?? ''),
        'date_fin' => (string) ($donnees['date_fin'] ?? ''),
    ];

    $r1 = R1_Saisies::verifier($pdo, $donnees);
    if (isset($r1['erreur'])) {
        afficherAccueil($pdo, $r1['erreur'], 'erreur', $saisie, $dateJourTexte);
        return;
    }

    $r2 = R2_Dates::verifier(
        trim($saisie['date_debut']),
        trim($saisie['date_fin']),
        $dateJourTexte
    );
    if (isset($r2['erreur'])) {
        afficherAccueil($pdo, $r2['erreur'], 'erreur', $saisie, $dateJourTexte);
        return;
    }

    $erreurR3 = R3_Delai::verifier($r2['date_jour'], $r2['debut']);
    if ($erreurR3 !== null) {
        afficherAccueil($pdo, $erreurR3, 'erreur', $saisie, $dateJourTexte);
        return;
    }

    $erreurR4 = R4_Disponibilite::verifier(
        $pdo,
        $r2['debut'],
        $r2['fin'],
        $r1['couverts']
    );
    if ($erreurR4 !== null) {
        afficherAccueil($pdo, $erreurR4, 'erreur', $saisie, $dateJourTexte);
        return;
    }

    $erreurB1 = B1_Chevauchement::verifier(
        $pdo,
        $r1['client'],
        $r2['debut'],
        $r2['fin']
    );
    if ($erreurB1 !== null) {
        afficherAccueil($pdo, $erreurB1, 'erreur', $saisie, $dateJourTexte);
        return;
    }

    $repas = $r1['couverts'] * $r2['nb_jours'];
    $ecartJours = R2_Dates::ecartJours($r2['date_jour'], $r2['debut']);

    $montant = R5_BaseMajoration::calculer($repas, $r1['prix_couvert'], $ecartJours);
    $montant = R6_Remise::appliquer($montant, $repas);
    $montant = R7_Arrondi::appliquer($montant);

    $stmt = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation, remboursement)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation, NULL, 0)"
    );
    $stmt->execute([
        ':client' => $r1['client'],
        ':menu' => $r1['menu'],
        ':couverts' => $r1['couverts'],
        ':date_debut' => $r2['debut']->format('Y-m-d'),
        ':date_fin' => $r2['fin']->format('Y-m-d'),
        ':montant' => $montant,
        ':date_reservation' => $r2['date_jour']->format('Y-m-d'),
    ]);

    $idCree = $pdo->lastInsertId();
    $montantFormate = R7_Arrondi::formaterAriary($montant);
    afficherAccueil(
        $pdo,
        "Réservation n° $idCree enregistrée pour {$r1['client']} — montant $montantFormate.",
        'succes',
        [],
        $dateJourTexte
    );
});

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $dateJourTexte = trim((string) ($donnees['date_jour'] ?? '2026-03-02'));
    if ($dateJourTexte === '') {
        $dateJourTexte = '2026-03-02';
    }

    $resultat = R8_Annulation::annuler($pdo, $id, $dateJourTexte);
    afficherAccueil(
        $pdo,
        $resultat['message'],
        $resultat['succes'] ? 'succes' : 'erreur',
        [],
        $dateJourTexte
    );
});

Flight::start();
