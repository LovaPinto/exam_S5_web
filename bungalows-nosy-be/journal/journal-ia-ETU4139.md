# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTOARIMANANA Safidiniaina Tsiky Fitiavana
**Numéro étudiant :** ETU004139
**Binôme avec :** LOVASOA Alexis Etienne (ETU004526)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 13h15 | ChatGPT | Comprendre et réaliser la validation des dates (R1) | Gardée | Création de Validation.php et intégration dans la route POST /devis | Tests des dates valides et invalides | `d189827` |
| 2 | 13h35 | ChatGPT | Comprendre et réaliser le contrôle de capacité (R3) | Gardée | Ajout de validerCapacite() et récupération de la capacité depuis SQLite | Tests de capacité sur Ylang et Vanille | `d6442cb` |
| 3 | 13h47 | ChatGPT | Comprendre et implémenter le contrôle de durée et des adultes (R4) | Gardée | Ajout de validerDureeAdultes() et intégration dans POST /devis | Tests de durée, adultes et erreurs simultanées | `3eeffe9` |
| 4 | 14h10 | ChatGPT | Relire la disponibilité R2 du binôme et intégrer les règles R1 à R4 | Modifiée | Ajout du contrôle des fermetures et de la possibilité d'ignorer une réservation | Relecture du code et tests de validation | `4ac7b36` |
| 5 | Heure à confirmer | ChatGPT | Compléter les notes et la relecture croisée du niveau 1 | Gardée | Documentation des cas limites et des réponses aux questions 1 et 2 | Relecture des fichiers Markdown | `d909e24` |
| 6 | Heure à confirmer | ChatGPT | Comprendre les commandes Git et la création du tag niveau-1 | Modifiée | Création et documentation du tag | Vérification de l'étiquette Git | `f44b8a2` |
| 7 | 14h50  | ChatGPT GPT-6.2 | Implémenter la tarification selon les saisons (R5) | Gardée | Création de TarificationSejour.php et ajout de coefficientSaison() | Saison basse : 180 000 Ar, saison moyenne : 216 000 Ar | `db997b5` |
| 8 | 14h53  | ChatGPT GPT-6.2 | Implémenter la majoration du week-end (R6) | Gardée | Ajout de coefficientWeekend() et modification de prixNuit() | Vanille du 4 au 7 février 2027 : 612 000 Ar | `eef1f59` |
| 9 | 14h56  | ChatGPT GPT-6.2 | Implémenter le contrôle de la durée minimale (R7) | Gardée | Ajout de dureeMinimale() et validerDureeMinimale() | Séjour d'une nuit en saison basse et moyenne accepté | `bf46e3a` |
| 10 | 15h03  | ChatGPT GPT-6.2 | Intégrer les règles R5 à R7 dans Reservation.php | Gardée | Calcul du sous-total et affichage du détail des nuits | Sous-total de 612 000 Ar | `295de39` |
| 11 | 15h09  | ChatGPT GPT-6.2 | Corriger l'affichage du nombre de nuits en ariary | Modifiée | Ajout de l'unité nuit(s) au nombre de nuits | Affichage correct du nombre de nuits | `295de39` |
| 12 | 15h11  | ChatGPT GPT-6.2 | Compléter les notes et journaux des règles R5 à R7 | Gardée | Documentation des cas limites et des jeux d'essai | Relecture des fichiers Markdown | `994b979` |
| 13 | 15h34  | ChatGPT GPT-6.2 | Relire le code R8 à R12 de la Personne B | Gardée | Analyse des commits et identification des règles incorrectes ou manquantes | Relecture des contributions du binôme | `285b218` |
| 14 | 15h36  | ChatGPT GPT-6.2 | Corriger et intégrer les règles financières R8 à R12 | Modifiée | Calculs entiers, requête SQL de fidélité, choix de la remise et utilisation de la date simulée | Vérification de la syntaxe PHP et tests A et B | `285b218` |
| 15 | 15h39  | ChatGPT GPT-6.2 | Résoudre la double déclaration de disponibilite() | Gardée | Conservation d'une seule méthode de disponibilité complète | Vérification avec php -l | `285b218` |
| 16 | 15h42  | ChatGPT  | Diagnostiquer l'erreur HTTP 500 | Gardée | Vérification du schéma SQLite et activation temporaire des exceptions Flight | Identification de l'erreur Class Tarification not found | `285b218` |
| 17 | 15h49 | ChatGPT  | Corriger le namespace de Tarification et intégrer le devis complet | Gardée | Utilisation de \Bungalows\Tarification::calculer() | Test A : total 624 000 Ar, acompte 184 000 Ar | `285b218` |
| 18 | 15h50 | ChatGPT  | Vérifier le calcul de la remise de longue durée | Gardée | Comparaison des résultats avec les montants attendus | Test B : remise 10 %, net 1 198 800 Ar et acompte 360 000 Ar | `285b218` |
| 19 | Après 15h50 | ChatGPT  | Compléter NOTES.md et les journaux du niveau 2 | À confirmer | Documentation des contributions, des cas limites, du bogue et des réponses Q3 et Q4 | Relecture des fichiers Markdown |  |
| 20 | Vers 16h21 | ChatGPT GPT-6.2 | Comprendre les tâches R13 et R14 attribuées à la Personne A | Gardée | Identification des fonctionnalités d'annulation à réaliser | Comparaison avec les exigences du sujet | `8fef5b8` |
| 21 | Vers 16h21 | ChatGPT GPT-6.2 | Construire la table de décision des annulations | Gardée | Ajout des seuils de pénalité dans NOTES.md | Vérification des paliers des deux saisons | `8fef5b8` |
| 22 | Vers 16h21 | ChatGPT GPT-6.2 | Implémenter le calcul des pénalités R13 | Gardée | Création de Annulation.php et utilisation de calculs monétaires entiers | Tests R13 à 14, 7 et 5 jours réussis | `fb4ad5e` |
| 23 | Vers 16h22 | ChatGPT GPT-6.2 | Implémenter les annulations en haute saison R14 | Gardée | Réutilisation de TarificationSejour::coefficientSaison() et doublement des seuils | Tests R14 à 28, 13, 4 et 3 jours réussis | `b34def3` |
| 24 | Entre 16h22 et 16h26 | ChatGPT GPT-6.2 | Intégrer l'annulation logique dans Reservation.php | Gardée | Vérification du statut, calcul des pénalités et mise à jour SQLite | Annulation de la réservation N° 3 réussie | `cb14b64` |
| 25 | Entre 16h22 et 16h27 | ChatGPT GPT-6.2 | Créer un script de test automatique pour R13 et R14 | Gardée | Création de tests/test-annulation.php | 7 tests réussis et 0 test échoué | `cb14b64` |
| 26 | 16h26 | ChatGPT GPT-6.2 | Vérifier les résultats de l'annulation dans le navigateur | Gardée | Comparaison des résultats avec les montants attendus | Pénalité de 136 800 Ar, remboursement de 200 Ar, reste dû de 0 Ar, statut ANNULEE | `cb14b64` |
| 27 | Après 16h27 | ChatGPT GPT-6.2 | Compléter les fichiers Markdown du niveau 3 | Gardée après relecture | Documentation des règles R13 et R14, des cas limites et des réponses Q5 et Q6 | Vérification des hash et des résultats des tests | À compléter après commit |

## Bilan personnel (trois à cinq lignes)

1. J'ai identifié et corrigé une erreur d'affichage du nombre de nuits, une double déclaration de méthode et une erreur de namespace PHP avec l'aide de l'IA.
2. J'ai compris l'importance des calculs monétaires entiers, des dates simulées et du choix de la remise la plus avantageuse.
3. Je peux expliquer le calcul des pénalités d'annulation, le doublement des seuils en haute saison et le calcul du remboursement et du reste dû.
4. J'ai vérifié les propositions de l'IA à l'aide de tests automatiques et de tests dans le navigateur.
5. J'ai compris l'intérêt de la suppression logique pour conserver l'historique des réservations annulées.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.