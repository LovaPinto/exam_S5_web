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

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Arrivée égale à la date du jour | Acceptée | Test formulaire |
| 2 | R1 | Arrivée dans le passé | Refusée | Test formulaire |
| 3 | R1 | Arrivée et départ identiques | Refusé | Test formulaire |
| 4 | R1 | Départ avant l'arrivée | Refusé | Test formulaire |
| 5 | R1 | Date inexistante : 30 février | Refusée | Requête curl |
| 6 | R1 | Format de date incorrect | Refusé | Requête curl |
| 7 | R3 | Ylang : 2 adultes et 1 enfant (3 places sur 2) | Refusée | Test formulaire |
| 8 | R3 | Vanille : 2 adultes et 4 enfants (4 places sur 4) | Acceptée | Test formulaire |
| 9 | R3 | Vanille : 2 adultes et 5 enfants (5 places sur 4) | Refusée | Test formulaire |
| 10 | R4 | Séjour de 30 nuits | Accepté | Test formulaire |
| 11 | R4 | Séjour de 31 nuits | Refusé | Test formulaire |
| 12 | R4 | Aucun adulte | Refusé | Test formulaire ou curl |
| 13 | R3, R4 | Capacité dépassée, 31 nuits et aucun adulte | Refus avec trois erreurs | Test formulaire ou curl |



## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
