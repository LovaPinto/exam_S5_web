# Notes du binôme

**Binôme :** Prénom NOM (A) : RAKOTOARIMANANA Safidiniaina Tsiky Fitiavana et Prénom NOM (B) : LOVASOA Alexis Etienne
**Groupe / classe :** Groupe B - P18B L3-S5

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1 : Validation des dates, R3 : Capacité, R4 : Durée et adultes | R2 : Disponibilité |
| 2 | R5 : Tarification selon les saisons, R6 : Majoration du week-end, R7 : Durée minimale du séjour, relecture, correction et intégration des règles R8 à R12 | R8 : Remise de longue durée, R9 : Remise de fidélité, R10 : Non-cumul des remises, R11 : Taxe de séjour, R12 : Acompte |
| 3 | R13 : Calcul des pénalités, remboursement et reste dû, R14 : Annulation en haute saison, intégration de l'annulation logique et tests | R9 : Vérification des séjours terminés, R15 : Réservation sécurisée et script concurrence.php |

## Architecture choisie

- `Base.php` : connexion à la base de données SQLite.
- `Dates.php` : manipulation et vérification des dates.
- `Validation.php` : validation des dates (R1), contrôle de capacité (R3), contrôle de durée et des adultes (R4).
- `Reservation.php` : vérification de disponibilité (R2), coordination des validations et intégration des règles R1 à R12 dans le devis.
- `Controller/ReservationController.php` : coordination entre les routes Flight PHP et les classes métier.
- `src/TarificationSejour.php` : calcul du coefficient de saison (R5), majoration du vendredi et du samedi (R6), contrôle de la durée minimale du séjour (R7).
- `src/Tarification.php` : calcul de la remise de longue durée (R8), remise de fidélité (R9), choix de la remise la plus avantageuse (R10), taxe de séjour (R11) et acompte (R12).
- `public/index.php` : définition des routes et traitement des demandes HTTP.

Les calculs monétaires sont réalisés avec des entiers afin d'éviter les erreurs d'arrondi liées aux nombres flottants.

La date du jour simulée est utilisée pour le calcul de la fidélité et de l'acompte.



- `src/Annulation.php` : calcul du nombre de jours avant l'arrivée, détermination du taux de pénalité (R13), gestion des seuils de haute saison (R14), calcul du remboursement et du reste dû.
- `src/Reservation.php` : intégration de l'annulation logique, vérification des conditions d'annulation et mise à jour du statut de la réservation dans SQLite.
- `tests/test-annulation.php` : vérification automatique des sept jeux d'essai des règles R13 et R14.

L'annulation utilise la date du jour simulée et non la date réelle du système.

La réservation annulée reste enregistrée dans la base de données avec le statut ANNULEE, sa pénalité, son remboursement et sa date d'annulation.

Les montants financiers sont calculés avec des entiers.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Arrivée égale à la date du jour | Acceptée | Test formulaire |
| 2 | R1 | Arrivée dans le passé | Refusée | Test formulaire |
| 3 | R1 | Arrivée et départ identiques | Refusé | Test formulaire |
| 4 | R1 | Départ avant l'arrivée | Refusé | Test formulaire |
| 5 | R1 | Date inexistante : 30 février | Refusée | Requête curl |
| 6 | R1 | Format de date incorrect | Refusé | Requête curl |
| 7 | R2 | Arrivée le jour du départ d'un autre client | Acceptée si aucun autre conflit | Test formulaire |
| 8 | R2 | Chevauchement de deux réservations | Refusé | Test formulaire |
| 9 | R2 | Séjour pendant une fermeture | Refusé | Test formulaire |
| 10 | R2 | Départ le jour du début d'une fermeture | Accepté | Test formulaire |
| 11 | R2 | Arrivée le jour de la réouverture | Acceptée | Test formulaire |
| 12 | R2 | Ignorer une réservation précise | Accepté si aucun autre conflit | Test de la méthode disponibilite() |
| 13 | R3 | Ylang : 2 adultes et 1 enfant (3 places sur 2) | Refusée | Test formulaire |
| 14 | R3 | Vanille : 2 adultes et 4 enfants (4 places sur 4) | Acceptée | Test formulaire |
| 15 | R3 | Vanille : 2 adultes et 5 enfants (5 places sur 4) | Refusée | Test formulaire |
| 16 | R4 | Séjour de 30 nuits | Accepté si les autres conditions sont respectées | Test formulaire |
| 17 | R4 | Séjour de 31 nuits | Refusé | Test formulaire |
| 18 | R4 | Aucun adulte | Refusé | Test formulaire ou curl |
| 19 | R3, R4 | Capacité dépassée, 31 nuits et aucun adulte | Refus avec trois erreurs | Test formulaire ou curl |
| 20 | R5 | Vanille en saison basse | 180 000 Ar/nuit hors week-end | Test formulaire réussi |
| 21 | R5 | Vanille en saison moyenne | 216 000 Ar/nuit hors week-end | Test formulaire réussi |
| 22 | R5 | Vanille en haute saison | 270 000 Ar/nuit hors week-end | À vérifier |
| 23 | R5 | Passage du 14 au 15 juillet | Passage de 120 % à 150 % | À vérifier |
| 24 | R6 | Nuit du vendredi ou du samedi | Majoration de 20 % | À vérifier individuellement |
| 25 | R6 | Vanille du 4 au 7 février 2027 | Sous-total de 612 000 Ar | Test formulaire réussi |
| 26 | R6 | Vendredi en haute saison | 324 000 Ar | À vérifier |
| 27 | R7 | Une nuit en saison basse | Accepté | Test formulaire réussi |
| 28 | R7 | Deux nuits en haute saison | Refus : minimum 3 nuits | À vérifier |
| 29 | R7 | Trois nuits pendant Noël | Refus : minimum 5 nuits | À vérifier |
| 30 | R7 | Cinq nuits pendant Noël | Accepté | À vérifier |
| 31 | R8 | Séjour de moins de 7 nuits | Aucune remise de longue durée | Test A réussi |
| 32 | R8 | Séjour de 7 nuits | Remise de longue durée de 10 % | Test B réussi le 18/12/2026 à 15h50 |
| 33 | R8 | Séjour de 14 nuits | Remise de longue durée de 15 % | À vérifier avec le test F |
| 34 | R9 | Client sans séjour terminé | Aucune remise de fidélité | Test A réussi |
| 35 | R9 | Client ayant 2 séjours terminés | Remise de fidélité de 5 % | À vérifier avec le test D2 |
| 36 | R9 | Client ayant 5 séjours terminés | Remise de fidélité de 8 % | À vérifier avec le test D |
| 37 | R9 | Client fidèle en haute saison | Remise de fidélité non applicable | À vérifier avec le test E |
| 38 | R9 | Email contenant des majuscules ou des espaces | Reconnaissance du même client | À vérifier |
| 39 | R9 | Réservation annulée ou future | Ne compte pas dans les séjours terminés | À vérifier |
| 40 | R10 | Remise de durée de 10 % et fidélité de 8 % | Seule la remise de 10 % est retenue | À vérifier avec le test C |
| 41 | R10 | Deux remises de même pourcentage | Priorité à la remise de longue durée | À vérifier |
| 42 | R11 | Séjour de 3 nuits avec 2 adultes | Taxe de 12 000 Ar | Test A réussi le 18/12/2026 à 15h49 |
| 43 | R11 | Séjour de 7 nuits avec 2 adultes | Taxe de 28 000 Ar | Test B réussi |
| 44 | R11 | Séjour de 14 nuits avec 2 adultes | Taxe limitée à 28 000 Ar | À vérifier avec le test F |
| 45 | R11 | Présence d'enfants | Les enfants sont exonérés de la taxe | À vérifier avec le test D |
| 46 | R12 | Net de 612 000 Ar | Acompte de 184 000 Ar | Test A réussi |
| 47 | R12 | Net de 1 198 800 Ar | Acompte de 360 000 Ar | Test B réussi |
| 48 | R12 | Arrivée dans moins de 7 jours | Paiement intégral du net | À vérifier avec le test G |
| 49 | R12 | Arrivée dans exactement 7 jours | Acompte de 30 % arrondi au millier supérieur | À vérifier |
| 50 | R12 | Acompte arrondi supérieur au net | Acompte plafonné au net | À vérifier |
| 51 | R13 | Annulation 14 jours avant l'arrivée hors haute saison | Pénalité de 0 %, remboursement de 137 000 Ar | Test automatique réussi |
| 52 | R13 | Annulation 7 jours avant l'arrivée | Pénalité de 30 %, soit 136 800 Ar | Test automatique et formulaire réussis |
| 53 | R13 | Annulation 5 jours avant l'arrivée | Pénalité de 70 %, soit 319 200 Ar | Test automatique réussi |
| 54 | R13 | Annulation 1 jour avant l'arrivée | Pénalité de 100 % | À vérifier |
| 55 | R13 | Annulation le jour de l'arrivée | Pénalité de 100 % | À vérifier |
| 56 | R13 | Montant versé supérieur à la pénalité | Remboursement de la différence | Test réussi : 200 Ar |
| 57 | R13 | Montant versé inférieur à la pénalité | Calcul du reste dû | Test réussi : 182 200 Ar |
| 58 | R13 | Pénalité égale à zéro | Remboursement intégral du montant versé | Test automatique réussi |
| 59 | R14 | Annulation 28 jours avant une arrivée en haute saison | Pénalité de 0 % | Test automatique réussi |
| 60 | R14 | Annulation 13 jours avant une arrivée en haute saison | Pénalité de 70 %, soit 1 020 600 Ar | Test automatique réussi |
| 61 | R14 | Annulation 4 jours avant une arrivée en haute saison | Pénalité de 70 % | Test automatique réussi |
| 62 | R14 | Annulation 3 jours avant une arrivée en haute saison | Pénalité de 100 %, soit 1 458 000 Ar | Test automatique réussi |
| 63 | R14 | Arrivée le 14 juillet | Application des seuils hors haute saison | À vérifier |
| 64 | R14 | Arrivée le 15 juillet | Application des seuils de haute saison | À vérifier |
| 65 | R13 | Réservation inexistante | Annulation refusée | À vérifier |
| 66 | R13 | Réservation déjà annulée | Annulation refusée | À vérifier |
| 67 | R13 | Annulation à la date du départ | Annulation refusée | À vérifier |
| 68 | R13 | Annulation après la date du départ | Annulation refusée | À vérifier |
| 69 | R13 | Annulation d'une réservation confirmée | Statut ANNULEE sans suppression physique | Test formulaire réussi le 18/12/2026 à 16h26 |
| 70 | R2, R13 | Nouvelle demande après annulation | Bungalow disponible si aucun autre conflit | À vérifier |
| 71 | R13 | Pénalité comportant une fraction de 0,5 Ar | Arrondi à l'ariary supérieur | À vérifier |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

### Question 1

Deux séjours se chevauchent si :

`arrivee_existante < depart_demande AND depart_existant > arrivee_demande`

Les comparaisons sont strictes afin de permettre une arrivée le jour du départ d'un autre client.

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | Non |
| 10 → 14 janvier | 13 → 15 janvier | Oui |
| 10 → 20 janvier | 12 → 13 janvier | Oui |
| 10 → 12 janvier | 10 → 12 janvier | Oui |

### Question 2

Le jour du départ ne représente pas une nuit occupée.
Un client peut quitter le bungalow le matin et un autre
client peut arriver l'après-midi du même jour.

Par exemple, si Rakoto quitte le bungalow le 14 janvier,
Rasoa peut arriver le 14 janvier sans chevauchement.

### Question 3

Une remise non cumulable signifie que plusieurs remises
sont applicables, mais qu'une seule peut être retenue.

Dans l'exemple C, le client Faly peut bénéficier d'une
remise de longue durée de 10 % et d'une remise de fidélité
de 8 %. La remise de 10 % est retenue, car elle est plus
avantageuse. Les deux remises ne sont pas additionnées.

Une remise non applicable signifie que les conditions
nécessaires pour bénéficier de cette remise ne sont
pas satisfaites.

Dans l'exemple E, le séjour du client Faly contient au
moins une nuit en haute saison. La remise de fidélité
n'est donc pas applicable, même si le client possède
suffisamment de séjours terminés.

La règle R9 détermine si la remise de fidélité est
applicable, tandis que la règle R10 sélectionne la
remise la plus avantageuse parmi les remises applicables.

### Question 4

La règle R11 impose une taxe de séjour de 2 000 Ar
par adulte et par nuit, limitée aux sept premières
nuits du séjour.

Pour un séjour de 14 nuits avec 2 adultes :

Nombre de nuits taxées = min(14, 7) = 7.

Taxe de séjour = 2 × 2 000 × 7 = 28 000 Ar.

Les sept nuits restantes ne sont pas taxées.
Les enfants sont exonérés.

La taxe de séjour n'est jamais remisée et elle
est payée sur place.

### Question 5

Une arrivée le 14 juillet correspond à la saison moyenne,
tandis qu'une arrivée le 15 juillet correspond à la haute saison.

Pour une annulation effectuée 13 jours avant l'arrivée :

- Le 14 juillet, les seuils hors haute saison s'appliquent.
  Une annulation entre 7 et 13 jours entraîne une pénalité de 30 %.

- Le 15 juillet, les seuils de haute saison s'appliquent.
  Une annulation entre 4 et 13 jours entraîne une pénalité de 70 %.

La différence s'explique par la règle R14, qui double les
seuils de jours lorsque la nuit d'arrivée est en haute saison.

La gérante applique des conditions plus strictes en haute
saison, car il peut être difficile de relouer rapidement
le bungalow après une annulation.

### Question 6

Supprimer une réservation avec DELETE serait une erreur,
car cela ferait disparaître définitivement son historique.

La gérante perdrait notamment :

- Les informations du client et les dates de son séjour.
- Les montants financiers de la réservation, notamment le
  net et la somme déjà versée.

La suppression logique permet de conserver la réservation
avec le statut ANNULEE, ainsi que la pénalité, le remboursement
et la date d'annulation.

Elle permet également de libérer le bungalow sans perdre
les informations nécessaires au suivi administratif et financier.

Une réservation annulée ne doit plus bloquer la disponibilité
du bungalow et ne doit pas être comptabilisée dans les
séjours terminés du programme de fidélité.

## Bogue le plus instructif

- Date : 18/12/2026, entre 15h38 et 15h49.
- Symptôme : erreur HTTP 500 lors du calcul du devis après l'intégration des règles R8 à R12.
- Cause : double déclaration de la méthode disponibilite(), puis recherche de la classe Tarification dans le mauvais namespace.
- Correction : suppression de la méthode en double et utilisation de \Bungalows\Tarification::calculer().
- Vérification : tests A et B réussis, avec respectivement un total de 624 000 Ar et de 1 226 800 Ar. Commit de correction : `285b218`.

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| Pénalité de 0 % | 14 jours ou plus | 28 jours ou plus |
| Pénalité de 30 % | 7 à 13 jours | 14 à 27 jours |
| Pénalité de 70 % | 2 à 6 jours | 4 à 13 jours |
| Pénalité de 100 % | 1 jour ou moins | 3 jours ou moins |

Seule la nuit d'arrivée détermine la saison applicable.

Une annulation après l'arrivée et avant le départ entraîne une pénalité de 100 %.

Une annulation à la date du départ ou après cette date est refusée.

Pénalité = intdiv(net × taux + 50, 100).

Remboursement = max(0, versé - pénalité).

Reste dû = max(0, pénalité - versé).