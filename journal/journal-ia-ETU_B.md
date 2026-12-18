# Journal IA : ETU<numéro_B>

> Renommez ce fichier en `journal/journal-ia-ETU<votre_numero>.md` et complétez vos informations et hash de commits.

- **Nom et prénom** : [À compléter — Étudiant B]
- **Numéro d'étudiant** : ETU[À compléter]

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Antigravity (Gemini) | Implémentation de R3 et R4 dans `src/R3_Delai.php` et `src/R4_Disponibilite.php`, et B1 dans `src/B1_Chevauchement.php` | **Gardée et vérifiée.** Requête préparée filtrant `statut = 'confirmee'` jour par jour et comparaison insensible à la casse avec `mb_strtolower`. | Exécution des tests HTTP N1-15 à N1-24 et B1-01 à B1-04 : 14/14 réussis. | [hash] |
| 2 | 2026-12-18 | Antigravity (Gemini) | Calcul du montant R5, R6, R7 uniquement en entiers dans `src/R5_BaseMajoration.php`, `src/R6_Remise.php` et `src/R7_Arrondi.php` | **Gardée et vérifiée.** Utilisation de `intdiv` et de `intdiv($montant + 99, 100) * 100` pour l'arrondi supérieur. | Exécution des tests HTTP N2-01 à N2-09 : tous les montants attendus correspondent exactement. | [hash] |

## Bilan personnel

- Une réponse ou un point de vigilance vérifié sur les cas limites : vérifier que l'arrondi supérieur donne bien `5 000 Ar` pour le cas N2-05 (`4 950` avant arrondi) et `467 800 Ar` pour N2-09 (`467 775` avant arrondi).
- Une partie du code que je sais expliquer sans l'aide de l'IA : la boucle de vérification jour par jour de R4 dans `R4_Disponibilite::verifier()` et l'ordre des opérations `R5_BaseMajoration` → `R6_Remise` → `R7_Arrondi`.
