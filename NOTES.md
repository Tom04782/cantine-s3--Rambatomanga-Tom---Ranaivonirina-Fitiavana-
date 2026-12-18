# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A |Rambatomanga Tom | ETU | 4851|
| Étudiant B |Ranaivonirina Fitiavana | ETU |4865 ￼￼|

Adresse du dépôt public : 

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();  
    $client = $donnees['client'] ?? '';              
   
    Flight::render('accueil', [
       
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
   
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();       

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php

$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   /

$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           



```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

- `public/index.php` : routes `GET /`, `POST /reserver` (ordre R1 → R2 → R3 → R4 → B1, puis R5 → R6 → R7) et `POST /annuler/@id` (R8).
- `src/R1_Saisies.php` : règle **R1** (client, couverts, menu).
- `src/R2_Dates.php` : règle **R2** (dates valides, ordre, durée max 5 jours).
- `src/R3_Delai.php` : règle **R3** (délai minimum de 2 jours).
- `src/R4_Disponibilite.php` : règle **R4** (max 120 couverts par jour).
- `src/R5_BaseMajoration.php` : règle **R5** (prix de base + majoration express 10 %).
- `src/R6_Remise.php` : règle **R6** (remise grand groupe 10 %).
- `src/R7_Arrondi.php` : règle **R7** (arrondi à la centaine supérieure).
- `src/R8_Annulation.php` : règle **R8** (annulation et remboursement).
- `src/B1_Chevauchement.php` : règle **B1** (pas de chevauchement pour un même client).

---

## Réponses aux questions de réflexion

### Niveau 1

1. On peut modifier ou contourner les contrôles HTML dans le navigateur. Le serveur PHP doit donc toujours tout revérifier avant d'enregistrer.
2. Dans `src/R4_Disponibilite.php` avec `WHERE statut = 'confirmee'`. Si on l'oubliait, Mme Hanta verrait des refus R4 injustifiés alors qu'il reste de la place (par exemple le cas N1-22).
3. Pour toujours afficher la même erreur et ne pas faire de calculs sur des saisies fausses. Exemple : nom vide (R1) + début le jour même (R3) → c'est **R1** qui s'affiche.

### Niveau 2

1. Les nombres à virgule créent de petites erreurs d'arrondi. En PHP, `0.1 + 0.2 == 0.3` donne `false` (car `0.1 + 0.2` vaut `0.3`), alors qu'en entiers le calcul reste exact.
2. Pour garder une trace tout en libérant les places. Si on supprimait la ligne, on perdrait le **montant d'origine** et la **date d'annulation** (et aussi le montant remboursé).
3. Pour ne pas dépendre de la date réelle du serveur. Pour les tests : (1) on peut rejouer les cas du `2026-03-02` n'importe quel jour ; (2) on peut changer la date facilement pour tester d'autres cas (comme `2026-03-06` dans N2-14).
