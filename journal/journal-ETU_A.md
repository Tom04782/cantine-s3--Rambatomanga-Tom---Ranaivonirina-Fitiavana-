# Journal de travail : ETU<numéro_A>

> Renommez ce fichier en `journal/journal-ETU<votre_numero>.md` et complétez vos informations personnelles et les hash de commits après votre `git push`.

- **Nom et prénom** : [À compléter — Étudiant A]
- **Numéro d'étudiant** : ETU[À compléter]
- **Rôle dans le binôme** : A
- **Dépôt** : [À compléter : https://github.com/<compte>/cantine-s3-<nom1>-<nom2>]
- **Binôme** : [À compléter — Étudiant B]

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Initialisation du dépôt « Projet de départ » | [hash] | Page d'accueil `GET /` affichée | Vérifié avec B |
| 2026-12-18 | T1 : route `POST /reserver` et affichage du message | [hash] | GET /, N1-09, N1-17 | Relu par B |
| 2026-12-18 | T2 : R1 (client, couverts, menu) et R2 (dates valides, ordre, durée <= 5 j) dans `src/R1_Saisies.php` et `src/R2_Dates.php` | [hash] | N1-01 à N1-14 | Relu par B |
| 2026-12-18 | T4 : vérification croisée du niveau 1 (R3 et R4) + tag `niveau-1` | [hash] | N1-01 à N1-24 | Relecture de `src/R3_Delai.php` et `src/R4_Disponibilite.php` |
| 2026-12-18 | T6 : route `POST /annuler/@id` et R8 dans `src/R8_Annulation.php` | [hash] | N2-10 à N2-19 | Relu par B |
| 2026-12-18 | T7 : vérification croisée du niveau 2 (R5 à R7) | [hash] | N2-01 à N2-09 | Relecture de `src/R5_BaseMajoration.php`, `src/R6_Remise.php` et `src/R7_Arrondi.php` |
| 2026-12-18 | Bonus B1 + T8 : `NOTES.md`, journaux, tag `niveau-2` | [hash] | B1-01 à B1-04 et les 43 cas N1/N2 | Vérification finale du dépôt |

## Difficultés rencontrées

- **Validation stricte des dates (`2026-02-30`).** `DateTimeImmutable::createFromFormat('!Y-m-d', ...)` convertit par défaut les dates invalides vers le mois suivant. Solution : comparer `$date->format('Y-m-d') === $texte` en plus de la regex `^\d{4}-\d{2}-\d{2}$`.
- **Couverts en texte libre (`12,5`, `abc`, `0`).** Solution : vérifier `ctype_digit()` avant de convertir en entier puis contrôler les bornes `[1, 50]`.

## Apprentissages

La validation côté serveur est indispensable même si des contraintes HTML existent, et les cas limites (dates inexistantes, écarts négatifs lors de l'annulation, statut `annulee` à ignorer) permettent de vérifier concrètement chaque règle métier.
