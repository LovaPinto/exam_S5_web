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
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 13H10 | 1 | Validation des dates (R1) | `d189827` | Dates valides, arrivée passée, départ incorrect, date inexistante | Réutilisation de Dates::lire() |
| 2 | 18/12 13h35 | 1 | Contrôle de capacité (R3) | `d6442cb` | Ylang 2/1 : refus, Vanille 2/4 : accepté, Vanille 2/5 : refus | Arrondi supérieur avec intdiv() |
| 3 | 18/12 13h47 | 1 | Contrôle de durée et des adultes (R4) | `3eeffe9 ` | 30 nuits : accepté, 31 nuits : refus, 0 adulte : refus | Réutilisation de Dates::ecartJours() et accumulation des erreurs |
| 4 | 18/12 14h10 | 1 | Intégration des règles R1 à R4 | `4ac7b36` | Tests de validation et de disponibilité | Centralisation des règles métier dans Reservation.php |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `fba6665` | La détection des chevauchements est correcte, mais il manque le contrôle des périodes de fermeture et la possibilité d'ignorer une réservation précise. | En attente de correction |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | 00a2525 |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
