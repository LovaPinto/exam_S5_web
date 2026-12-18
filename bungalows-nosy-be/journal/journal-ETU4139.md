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
| 5 | 18/12 14h50  | 2 | Tarification selon les saisons (R5) | `HASH_R5` | Saison basse : 180 000 Ar, saison moyenne : 216 000 Ar | Utilisation des coefficients 100, 120 et 150 selon la date de chaque nuit |
| 6 | 18/12 14h53  | 2 | Majoration du week-end (R6) | `HASH_R6` | Vanille du 4 au 7 février 2027 : 612 000 Ar | Majoration multiplicative de 20 % le vendredi et le samedi |
| 7 | 18/12 14h56  | 2 | Contrôle de la durée minimale du séjour (R7) | `HASH_R7` | Séjour d'une nuit en saison basse et moyenne accepté | Vérification de toutes les nuits et application du minimum de 1, 3 ou 5 nuits |
| 8 | 18/12 15h03  | 2 | Intégration des règles R5, R6 et R7 | `HASH_INTEGRATION_N2` | Sous-total de 612 000 Ar et affichage du détail des nuits | Intégration de TarificationSejour dans Reservation.php |
| 9 | 18/12 15h11 | 2 | Vérification de la tarification et correction de l'affichage | À compléter | Saison basse : 180 000 Ar, saison moyenne : 216 000 Ar | Correction de l'affichage du nombre de nuits au lieu des ariary |
| 10 | | 2 | | | | |
| 11 | | 3 | | | | |
| 12 | | 3 | | | | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `fba6665` | La détection des chevauchements est correcte, mais il manque le contrôle des périodes de fermeture et la possibilité d'ignorer une réservation précise. Le nom de la classe ne correspond pas au nom du fichier Reservation.php. | `4ac7b36` (correction à confirmer) |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `00a2525` |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |