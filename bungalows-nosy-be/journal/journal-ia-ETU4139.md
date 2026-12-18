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
| 1 | 13h15 | ChatGPT  | Comprendre et réaliser la validation des dates (R1) | Gardée | Création de Validation.php et intégration dans la route POST /devis | Tests des dates valides et invalides | `d189827` |
| 2 | 13h35 | ChatGPT  | Comprendre et réaliser le contrôle de capacité (R3) | Gardée | Ajout de validerCapacite() et récupération de la capacité depuis SQLite | Tests de capacité sur Ylang et Vanille | `d6442cb` |
| 3 | 13h47 | ChatGPT  | Comprendre et implémenter le contrôle de durée et des adultes R4 | Gardée | Ajout de validerDureeAdultes() et intégration dans POST /devis | Tests de durée, adultes et erreurs simultanées | `3eeffe9` |
| 4 | 14h10 | ChatGPT  | Relire le R2 du binôme et intégrer les règles R1 à R4 | Modifiée | Ajout du contrôle des fermetures, possibilité d'ignorer une réservation et centralisation des validations dans Reservation.php | Relecture du commit fba6665 et tests du formulaire | `4ac7b36` |
| 5 | Heure à confirmer | ChatGPT  | Compléter les notes et la relecture croisée du niveau 1 | Gardée | Ajout des cas limites, des réponses aux questions 1 et 2 et des remarques sur le R2 | Relecture des fichiers Markdown | `d909e24` |
| 6 | Heure à confirmer | ChatGPT  | Comprendre les commandes Git et la création du tag niveau-1 | Modifiée | Création du tag et documentation dans le journal individuel | Vérification du tag et identification de son positionnement prématuré | `f44b8a2` |
| 7 | 14h50  | ChatGPT  | Comprendre et implémenter la tarification selon les saisons R5 | Gardée | Création de TarificationSejour.php et ajout de coefficientSaison() | Saison basse : 180 000 Ar, saison moyenne : 216 000 Ar | `HASH_R5` |
| 8 | 14h53  | ChatGPT  | Implémenter la majoration du vendredi et du samedi R6 | Gardée | Ajout de coefficientWeekend() et modification de prixNuit() avec un calcul entier | Vanille du 4 au 7 février 2027 : sous-total de 612 000 Ar | `HASH_R6` |
| 9 | 14h56  | ChatGPT  | Comprendre et implémenter le contrôle de durée minimale R7 | Gardée | Ajout de dureeMinimale() et validerDureeMinimale() avec parcours des nuits du séjour | Séjour d'une nuit en saison basse et moyenne accepté ; autres cas à vérifier | `HASH_R7` |
| 10 | 15h03 | ChatGPT  | Intégrer les règles R5, R6 et R7 dans Reservation.php | Gardée | Appel de TarificationSejour, calcul du sous-total et affichage du détail nuit par nuit | Vanille du 4 au 7 février 2027 : 612 000 Ar | `HASH_INTEGRATION_N2` |
| 11 | 15h09 | ChatGPT  | Corriger l'affichage du nombre de nuits en ariary | Modifiée | Conversion du nombre de nuits en chaîne de caractères avec l'unité nuit(s) | Affichage de 1 nuit(s) au lieu de 1 Ar | `HASH_CORRECTION_AFFICHAGE` |
| 12 | 15h11 | ChatGPT  | Vérifier les résultats et compléter les journaux du niveau 2 | À confirmer | Ajout des cas limites et des résultats des tests dans les fichiers Markdown | Saison moyenne : 216 000 Ar | À compléter |
| 13 | | | | | | | |
| 14 | | | | | | | |
| 15 | | | | | | | |
| 16 | | | | | | | |
| 17 | | | | | | | |
| 18 | | | | | | | |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment je l'ai repéré : le nombre de nuits était transmis sous forme d'entier à la vue, qui l'affichait comme un montant en ariary. J'ai constaté cette erreur dans le navigateur et corrigé l'affichage en ajoutant l'unité nuit(s).
2. Une chose comprise grâce à elle : la séparation des règles métier dans des classes PHP et le calcul des prix avec des coefficients entiers pour éviter les erreurs d'arrondi.
3. Une règle que je sais maintenant expliquer sans elle : R6. Les nuits du vendredi et du samedi sont majorées de 20 %. Cette majoration se multiplie avec le coefficient de saison, puis le résultat est arrondi à l'ariary le plus proche.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.