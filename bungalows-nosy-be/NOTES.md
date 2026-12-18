# Notes du binôme

**Binôme :** Prénom NOM (A) : RAKOTOARIMANANA Safidiniaina Tsiky Fitiavana et Prénom NOM (B) : LOVASOA Alexis Etienne
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1 : Validation des dates, R3 : Capacité, R4 : Durée et adultes | R2 : Disponibilité |
| 2 | | |
| 3 | | |

## Architecture choisie


- `Base.php` : connexion à la base de données SQLite.
- `Dates.php` : manipulation et vérification des dates.
- `Validation.php` : validation des dates (R1), contrôle de capacité (R3), contrôle de durée et des adultes (R4).
- `Reservation.php` : vérification de disponibilité (R2) et coordination des validations du niveau 1.
- `Controller/ReservationController.php` : coordination entre les routes Flight PHP et les classes métier.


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
| 16 | R4 | Séjour de 30 nuits | Accepté | Test formulaire |
| 17 | R4 | Séjour de 31 nuits | Refusé | Test formulaire |
| 18 | R4 | Aucun adulte | Refusé | Test formulaire ou curl |
| 19 | R3, R4 | Capacité dépassée, 31 nuits et aucun adulte | Refus avec trois erreurs | Test formulaire ou curl |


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


## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
