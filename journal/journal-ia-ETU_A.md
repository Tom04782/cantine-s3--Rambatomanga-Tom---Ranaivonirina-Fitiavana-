# Journal IA : ETU<numéro_A>

> Renommez ce fichier en `journal/journal-ia-ETU<votre_numero>.md` et complétez vos informations et hash de commits.

- **Nom et prénom** : [À compléter — Étudiant A]
- **Numéro d'étudiant** : ETU[À compléter]

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Antigravity (Gemini) | Implémentation de la route `POST /reserver` et des règles R1 et R2 dans `src/R1_Saisies.php` et `src/R2_Dates.php` | **Gardée et vérifiée.** Validation stricte `ctype_digit`, `mb_strlen`, `DateTimeImmutable` en UTC et comparaison de format pour rejeter `2026-02-30`. | Exécution des tests HTTP N1-01 à N1-14 sur serveur PHP intégré : 14/14 réussis. | [hash] |
| 2 | 2026-12-18 | Antigravity (Gemini) | Implémentation de la route `POST /annuler/@id` et de R8 dans `src/R8_Annulation.php` | **Gardée et vérifiée.** Gestion des 3 paliers (100 %, 50 %, 0 %), refus si écart < 0, déjà annulée ou id inconnu, `UPDATE` sans suppression. | Exécution des tests HTTP N2-10 à N2-19 + contrôle en base SQLite : 10/10 réussis. | [hash] |

## Bilan personnel

- Une réponse ou un point de vigilance vérifié sur les cas limites : vérifier que `DateTimeImmutable::createFromFormat` rejette bien `2026-02-30` (N1-11) et que l'annulation refuse un écart négatif (N2-17) tout en conservant le montant d'origine dans la table `reservations`.
- Une partie du code que je sais expliquer sans l'aide de l'IA : l'enchaînement des règles R1 → R2 → R3 → R4 → B1 dans `public/index.php` et le calcul des paliers de remboursement dans `R8_Annulation::annuler()`.
