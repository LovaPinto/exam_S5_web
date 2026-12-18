# Journal de bord individuel

**Nom et prénom :** RAKOTOARIMANANA Safidiniaina Tsiky Fitiavana
**Numéro étudiant :** ETU004139
**Binôme avec :** LOVASOA Alexis Etienne (ETU004526)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h10 | 1 | Validation des dates (R1) | `d189827` | Dates valides, arrivée passée, départ incorrect, date inexistante | Réutilisation de Dates::lire() |
| 2 | 18/12 13h35 | 1 | Contrôle de capacité (R3) | `d6442cb` | Ylang 2/1 : refus, Vanille 2/4 : accepté, Vanille 2/5 : refus | Arrondi supérieur avec intdiv() |
| 3 | 18/12 13h47 | 1 | Contrôle de durée et des adultes (R4) | `3eeffe9` | 30 nuits : accepté, 31 nuits : refus, 0 adulte : refus | Réutilisation de Dates::ecartJours() et accumulation des erreurs |
| 4 | 18/12 14h10 | 1 | Intégration des règles R1 à R4 | `4ac7b36` | Tests de validation et de disponibilité | Centralisation des règles métier dans Reservation.php |
| 5 | 18/12 14h50  | 2 | Tarification selon les saisons (R5) | `db997b5` | Saison basse : 180 000 Ar, saison moyenne : 216 000 Ar | Utilisation des coefficients entiers 100, 120 et 150 |
| 6 | 18/12 14h53  | 2 | Majoration du week-end (R6) | `eef1f59` | Vanille du 4 au 7 février 2027 : 612 000 Ar | Majoration multiplicative de 20 % le vendredi et le samedi |
| 7 | 18/12 14h56  | 2 | Contrôle de la durée minimale du séjour (R7) | `bf46e3a` | Séjour d'une nuit en saison basse et moyenne accepté | Parcours des nuits pour déterminer le minimum de 1, 3 ou 5 nuits |
| 8 | 18/12 15h03  | 2 | Intégration des règles R5, R6 et R7 dans le devis | `295de39` | Sous-total de 612 000 Ar et affichage correct du nombre de nuits | Intégration de TarificationSejour.php dans Reservation.php |
| 9 | 18/12 15h34  | 2 | Relecture des contributions R8 à R12 du binôme | `285b218` | Analyse des commits d1da229, b770b04, 6dbb4e1, a3aab47 et c21cd5a | Identification des erreurs de fidélité, de non-cumul et de calcul de l'acompte |
| 10 | 18/12 15h38  | 2 | Correction des règles R8 à R12 | `285b218` | Vérification de la syntaxe PHP et comparaison avec les règles métier | Calculs entiers, requête SQL de fidélité, choix de la remise et utilisation de la date simulée |
| 11 | 18/12 15h49 | 2 | Correction de l'erreur HTTP 500 et intégration du devis complet | `285b218` | Test A réussi : total 624 000 Ar et acompte 184 000 Ar | Suppression du doublon disponibilite() et correction du namespace Tarification |
| 12 | 18/12 15h50 | 2 | Vérification de la remise de longue durée | `285b218` | Test B réussi : remise de 10 %, net de 1 198 800 Ar et acompte de 360 000 Ar | Résultats conformes au jeu d'essai du professeur |
| 13 | 18/12 16h21 | 3 | Construction de la table de décision des annulations | `8fef5b8` | Vérification des quatre paliers pour les deux saisons | Table de décision complétée avant le développement |
| 14 | 18/12 16h21 | 3 | Implémentation du calcul des pénalités R13 | `fb4ad5e` | Tests à 14, 7 et 5 jours réussis | Calcul de la pénalité, du remboursement et du reste dû avec des entiers |
| 15 | 18/12 16h22 | 3 | Gestion des annulations en haute saison R14 | `b34def3` | Tests à 28, 13, 4 et 3 jours réussis | Doublement des seuils selon la saison de la nuit d'arrivée |
| 16 | 18/12 16h26 | 3 | Intégration et test de l'annulation dans le navigateur | `cb14b64` | Réservation N° 3 : pénalité de 136 800 Ar, remboursement de 200 Ar et reste dû de 0 Ar | Annulation logique avec statut ANNULEE |
| 17 | 18/12 16h27 et après | 3 | Vérification automatique des règles R13 et R14 | `cb14b64` | 7 tests réussis et 0 test échoué | Résultats conformes aux jeux d'essai du professeur |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `fba6665` | La détection des chevauchements est correcte, mais il manque le contrôle des périodes de fermeture et la possibilité d'ignorer une réservation précise. | `4ac7b36` : correction et intégration |
| 2 | `4cd1604` | R8 utilise des nombres flottants. R9 ne contient pas le calcul de fidélité. R10 mélange la taxe et les remises. R11 calcule correctement la taxe limitée aux sept premières nuits. R12 utilise la date réelle au lieu de la date simulée. Les méthodes de Tarification.php ne sont pas implémentées. | `285b218` : correction et intégration des règles R8 à R12 par la Personne A. Tests A et B réussis. Validation croisée finale à effectuer. |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `00a2525` |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |