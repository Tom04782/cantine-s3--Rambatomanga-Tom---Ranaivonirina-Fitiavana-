# Journal de travail : ETU<numéro_B>

> Renommez ce fichier en `journal/journal-ETU<votre_numero>.md` et complétez vos informations personnelles et les hash de commits après votre `git push`.

- **Nom et prénom** : [À compléter — Étudiant B]
- **Numéro d'étudiant** : ETU[À compléter]
- **Rôle dans le binôme** : B
- **Dépôt** : [À compléter : https://github.com/<compte>/cantine-s3-<nom1>-<nom2>]
- **Binôme** : [À compléter — Étudiant A]

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Clone du dépôt, `composer install`, `php bin/init-db.php` | [hash] | Page d'accueil affichée | Lecture du projet de départ avec A |
| 2026-12-18 | T3 : R3 (délai >= 2 j) et R4 (disponibilité <= 120/j) dans `src/R3_Delai.php` et `src/R4_Disponibilite.php` | [hash] | N1-15 à N1-24 | Relu par A |
| 2026-12-18 | T4 : relecture de R1/R2 et test complet du niveau 1 | [hash] | N1-01 à N1-24 | Relecture de `src/R1_Saisies.php` et `src/R2_Dates.php` |
| 2026-12-18 | T5 : R5, R6, R7 (calcul du montant en entiers) dans `src/R5_BaseMajoration.php`, `src/R6_Remise.php` et `src/R7_Arrondi.php` | [hash] | N2-01 à N2-09 | Relu par A |
| 2026-12-18 | Bonus B1 dans `src/B1_Chevauchement.php` + T7/T8 | [hash] | B1-01 à B1-04 et N2-10 à N2-19 | Vérification finale avec A |

## Difficultés rencontrées

- **Arrondi à la centaine supérieure en entiers.** Sans flottants ni `round()`, la formule `intdiv($montant + 99, 100) * 100` permet de laisser `5 000` inchangé tout en arrondissant `4 950` à `5 000` et `5 001` à `5 100`.
- **Comparaison insensible à la casse pour B1 avec accents.** `mb_strtolower(..., 'UTF-8')` en PHP gère correctement les caractères accentués comme `Lycée`.

## Apprentissages

L'ordre des calculs de tarification (base, majoration express, remise grand groupe, puis arrondi final) et l'utilisation exclusive d'entiers avec `intdiv` évitent les erreurs d'arrondi des nombres à virgule flottante.
