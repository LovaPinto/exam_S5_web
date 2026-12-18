<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Reservation
{
    public function __construct(private PDO $db)
    {
    }

    public function db(): PDO
    {
        return $this->db;
    }

    // ==================================================
    // NIVEAUX 1 ET 2 : VALIDATION ET CALCUL DU DEVIS
    // ==================================================

    public function devis(array $saisie, string $jour): array
    {
        // R1 : Validation des dates.
        $erreurs = Validation::validerDates(
            $saisie['arrivee'],
            $saisie['depart'],
            $jour
        );

        // Continuer uniquement si les dates sont valides.
        if (empty($erreurs)) {

            // Récupération du bungalow.
            $stmt = $this->db->prepare(
                'SELECT * FROM bungalow WHERE id = :id'
            );

            $stmt->execute([
                'id' => $saisie['id_bungalow']
            ]);

            $bungalow = $stmt->fetch();

            // R3 : Contrôle de capacité.
            if ($bungalow === false) {

                $erreurs[] = 'Bungalow inexistant.';

            } else {

                $erreurs = array_merge(
                    $erreurs,
                    Validation::validerCapacite(
                        $saisie['adultes'],
                        $saisie['enfants'],
                        (int) $bungalow['capacite']
                    )
                );
            }

            // R4 : Contrôle de durée et des adultes.
            $erreurs = array_merge(
                $erreurs,
                Validation::validerDureeAdultes(
                    $saisie['arrivee'],
                    $saisie['depart'],
                    $saisie['adultes']
                )
            );

            // R2 et R7.
            // Continuer si les validations initiales sont correctes.
            if (empty($erreurs)) {

                // R2 : Contrôle de disponibilité.
                $disponible = $this->disponibilite(
                    $saisie['id_bungalow'],
                    $saisie['arrivee'],
                    $saisie['depart']
                );

                if (!$disponible) {

                    $erreurs[] =
                        'Bungalow indisponible pour cette période.';
                }

                // R7 : Contrôle de la durée minimale.
                $erreurs = array_merge(
                    $erreurs,
                    TarificationSejour::validerDureeMinimale(
                        $saisie['arrivee'],
                        $saisie['depart']
                    )
                );
            }
        }

        // Structure du résultat.
        $resultat = [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => false,
        ];

        // Aucun calcul financier si la demande est invalide.
        if (!empty($erreurs)) {
            return $resultat;
        }

        // ==================================================
        // R5 ET R6 : CALCUL DU PRIX DES NUITS
        // ==================================================

        $tarification = TarificationSejour::calculer(
            (int) $bungalow['prix_base'],
            $saisie['arrivee'],
            $saisie['depart']
        );

        // ==================================================
        // R8 A R12 : CALCUL FINANCIER
        // ==================================================

        $finance = \Bungalows\Tarification::calculer(
            $this->db,
            $tarification['sous_total'],
            $tarification['nombre_nuits'],
            $saisie['adultes'],
            $saisie['email'],
            $saisie['arrivee'],
            $jour,
            $tarification['haute_saison']
        );

        // ==================================================
        // AFFICHAGE DES VALIDATIONS
        // ==================================================

        $resultat['lignes'][] = [
            'Validation R1',
            'Dates valides'
        ];

        $resultat['lignes'][] = [
            'Validation R3',
            'Capacité respectée'
        ];

        $resultat['lignes'][] = [
            'Validation R4',
            'Durée et adultes valides'
        ];

        $resultat['lignes'][] = [
            'Validation R2',
            'Bungalow disponible'
        ];

        $resultat['lignes'][] = [
            'Validation R7',
            'Durée minimale respectée'
        ];

        // ==================================================
        // INFORMATIONS DU SEJOUR
        // ==================================================

        $resultat['lignes'][] = [
            'Nombre de nuits',
            $tarification['nombre_nuits'] . ' nuit(s)'
        ];

        $resultat['lignes'][] = [
            'Durée minimale',
            TarificationSejour::dureeMinimale(
                $saisie['arrivee'],
                $saisie['depart']
            ) . ' nuit(s)'
        ];

        $resultat['lignes'][] = [
            'Haute saison',
            $tarification['haute_saison'] ? 'Oui' : 'Non'
        ];

        // R5 et R6 : Sous-total des nuits.
        $resultat['lignes'][] = [
            'Sous-total',
            $tarification['sous_total']
        ];

        // ==================================================
        // R8, R9 ET R10 : REMISES
        // ==================================================

        $resultat['lignes'][] = [
            'Séjours terminés',
            $finance['nombre_sejours'] . ' séjour(s)'
        ];

        $resultat['lignes'][] = [
            'Remise de longue durée possible',
            $finance['taux_duree'] . ' %'
        ];

        $resultat['lignes'][] = [
            'Remise de fidélité applicable',
            $finance['taux_fidelite'] . ' %'
        ];

        $resultat['lignes'][] = [
            'Type de remise retenue',
            $finance['type_remise']
        ];

        $resultat['lignes'][] = [
            'Pourcentage de remise',
            $finance['taux_remise'] . ' %'
        ];

        $resultat['lignes'][] = [
            'Montant de la remise',
            $finance['montant_remise']
        ];

        // Montant net après remise.
        $resultat['lignes'][] = [
            'Net',
            $finance['net']
        ];

        // ==================================================
        // R11 : TAXE DE SEJOUR
        // ==================================================

        $resultat['lignes'][] = [
            'Taxe de séjour (sur place)',
            $finance['taxe']
        ];

        // Total = Net + Taxe.
        $resultat['lignes'][] = [
            'Total',
            $finance['total']
        ];

        // ==================================================
        // R12 : ACOMPTE
        // ==================================================

        $resultat['lignes'][] = [
            'Acompte (en ligne)',
            $finance['acompte']
        ];

        // Détail du prix de chaque nuit.
        $resultat['detail'] = $tarification['detail'];

        $resultat['lignes'][] = [
            'Résultat',
            'Demande acceptable'
        ];

        // La réservation effective sera implémentée au niveau 3.
        $resultat['reservable'] = false;

        return $resultat;
    }

    // R2 : Vérification de disponibilité.
    public function disponibilite1(
        int $id_bungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): bool
    {
        $sql = "
            SELECT
                (
                    SELECT COUNT(*)
                    FROM reservation
                    WHERE id_bungalow = :id_bungalow
                    AND statut = 'CONFIRMEE'
                    AND arrivee < :depart
                    AND depart > :arrivee
                    AND (
                        :id_ignore IS NULL
                        OR id <> :id_ignore
                    )
                )
                +
                (
                    SELECT COUNT(*)
                    FROM fermeture
                    WHERE id_bungalow = :id_bungalow
                    AND debut < :depart
                    AND fin > :arrivee
                )
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':id_bungalow',
            $id_bungalow,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':arrivee',
            $arrivee,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':depart',
            $depart,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':id_ignore',
            $idReservationIgnoree,
            $idReservationIgnoree === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_INT
        );

        $stmt->execute();

        return (int) $stmt->fetchColumn() === 0;
    }

    // R15 : contrôle et enregistrement atomiques de la réservation.
    public function reserver(
        array $saisie,
        string $jour
    ): array
    {
        $this->db->exec('BEGIN IMMEDIATE');
        $transactionActive = true;

        try {
            $devis = $this->devis($saisie, $jour);

            if (
                empty($devis['erreurs'])
                && !$this->disponibilite1(
                    $saisie['id_bungalow'],
                    $saisie['arrivee'],
                    $saisie['depart']
                )
            ) {
                $devis['erreurs'][] =
                    'Bungalow indisponible pour cette période.';
            }

            if (!empty($devis['erreurs'])) {
                $this->db->exec('ROLLBACK');
                $transactionActive = false;

                return [
                    'resultat' => $devis,
                    'message' => [
                        'type' => 'erreur',
                        'texte' => 'Réservation non enregistrée.',
                    ],
                ];
            }

            $nombreNuits = count($devis['detail']);
            $sousTotal = array_sum(array_column($devis['detail'], 1));
            $hauteSaison = TarificationSejour::contientHauteSaison(
                $saisie['arrivee'],
                $saisie['depart']
            );

            $tauxLongueDuree = $nombreNuits >= 14
                ? 15
                : ($nombreNuits >= 7 ? 10 : 0);
            $remiseLongueDuree = $this->calculerRemise(
                $nombreNuits,
                $sousTotal
            );

            $sejoursTermines = 0;
            $email = trim($saisie['email']);

            if ($email !== '') {
                $stmt = $this->db->prepare(
                    "SELECT COUNT(*)
                     FROM reservation
                     WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
                       AND statut = 'CONFIRMEE'
                       AND depart <= :jour"
                );
                $stmt->execute([
                    'email' => $email,
                    'jour' => $jour,
                ]);
                $sejoursTermines = (int) $stmt->fetchColumn();
            }

            $tauxFidelite = $hauteSaison
                ? 0
                : ($sejoursTermines >= 5
                    ? 8
                    : ($sejoursTermines >= 2 ? 5 : 0));

            $tauxRemise = $tauxLongueDuree >= $tauxFidelite
                ? $tauxLongueDuree
                : $tauxFidelite;
            $remiseFidelite = intdiv(
                $sousTotal * $tauxFidelite + 50,
                100
            );
            $remise = $this->ne_se_cumulent_pas(
                $sousTotal,
                $remiseFidelite,
                $remiseLongueDuree
            );
            $net = $sousTotal - $remise;
            $taxe = $this->calculerTaxeSejour(
                $saisie['adultes'],
                $nombreNuits
            );
            $acompte = $this->calculerAcompte(
                $net,
                $saisie['arrivee'],
                $jour
            );

            $stmt = $this->db->prepare(
                "INSERT INTO reservation (
                    id_bungalow,
                    nom_client,
                    email,
                    arrivee,
                    depart,
                    adultes,
                    enfants,
                    statut,
                    net,
                    taxe,
                    verse,
                    cree_le
                ) VALUES (
                    :id_bungalow,
                    :nom_client,
                    :email,
                    :arrivee,
                    :depart,
                    :adultes,
                    :enfants,
                    'CONFIRMEE',
                    :net,
                    :taxe,
                    :verse,
                    :cree_le
                )"
            );
            $stmt->execute([
                'id_bungalow' => $saisie['id_bungalow'],
                'nom_client' => $saisie['nom_client'],
                'email' => $email,
                'arrivee' => $saisie['arrivee'],
                'depart' => $saisie['depart'],
                'adultes' => $saisie['adultes'],
                'enfants' => $saisie['enfants'],
                'net' => $net,
                'taxe' => $taxe,
                'verse' => $acompte,
                'cree_le' => $jour,
            ]);
            $idReservation = (int) $this->db->lastInsertId();

            $this->db->exec('COMMIT');
            $transactionActive = false;

            $devis['lignes'][] = ['Sous-total', $sousTotal];
            $devis['lignes'][] = [
                'Remise',
                $remise . ' Ar (' . $tauxRemise . ' %)',
            ];
            $devis['lignes'][] = ['Net', $net];
            $devis['lignes'][] = ['Taxe de séjour', $taxe];
            $devis['lignes'][] = ['Total', $net + $taxe];
            $devis['lignes'][] = ['Acompte versé', $acompte];
            $devis['reservable'] = false;

            return [
                'resultat' => $devis,
                'message' => [
                    'type' => 'ok',
                    'texte' => 'Réservation n°' . $idReservation
                        . ' enregistrée. Acompte versé : '
                        . number_format($acompte, 0, ',', ' ') . ' Ar.',
                ],
            ];
        } catch (\Throwable $e) {
            if ($transactionActive) {
                try {
                    $this->db->exec('ROLLBACK');
                } catch (\Throwable $rollbackError) {
                    throw new \RuntimeException(
                        'Échec du rollback de la réservation.',
                        0,
                        $rollbackError
                    );
                }
            }

            throw $e;
        }
    }

    // Annulation : à compléter au niveau 3.
    public function annuler(int $id, string $jour): array
    {
        return [
            'resultat' => [
                'erreurs' => [$texte],
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ],
            'message' => null
        ];
    };

    // Vérification de la date simulée.
    if (Dates::lire($jour) === null) {
        return $refus("Date d'annulation invalide.");
    }

    // Recherche de la réservation.
    $sql = "
        SELECT r.*, b.nom AS nom_bungalow
        FROM reservation r
        JOIN bungalow b ON b.id = r.id_bungalow
        WHERE r.id = :id
    ";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        'id' => $id
    ]);

    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérification de l'existence.
    if ($reservation === false) {
        return $refus("Réservation inexistante.");
    }

    // Vérification du statut.
    if ($reservation['statut'] === 'ANNULEE') {
        return $refus("Cette réservation est déjà annulée.");
    }

    // Vérification de la date de départ.
    if ($jour >= $reservation['depart']) {
        return $refus(
            "Impossible d'annuler un séjour terminé."
        );
    }

    //taxe de reservation
    public function taxe(int $adultes,int $enfants,string $date_arive,string $date_depart): float {
    $taxe_adulte = 5.0;
    $taxe_enfant = 2.5;
    $nombreNuits = self::nombreNuits($date_arive,$date_depart);

    return (
        ($adultes * $taxe_adulte) +
        ($enfants * $taxe_enfant)
    ) * $nombreNuits;
}

    public function calculerRemise(int $nombreNuits,int $totalNuits
    ): int {
        if ($nombreNuits < 1 || $totalNuits < 0) {
            throw new \InvalidArgumentException(
                "Nombre de nuits ou montant invalide."
            );
        }

        if ($nombreNuits >= 14) {
            $taux = 0.15;
        } elseif ($nombreNuits >= 7) {
            $taux = 0.10;
        } else {
            $taux = 0;
        }

        return (int) round($totalNuits * $taux);
    }

    // Remises non cumulables : choisir le montant le plus élevé.
    public function ne_se_cumulent_pas(
        int $sousTotal,
        int $remiseFidelite,
        int $remiseLongueDuree
    ): int {
        if (
            $sousTotal < 0
            || $remiseFidelite < 0
            || $remiseLongueDuree < 0
        ) {
            throw new \InvalidArgumentException('Valeur invalide.');
        }

        return max($remiseFidelite, $remiseLongueDuree);
    }

public function calculerTaxeSejour(
    int $adultes,
    int $nombreNuits
): int {

    if ($adultes < 1 || $nombreNuits < 1) {
        throw new \InvalidArgumentException(
            "Le nombre d'adultes et de nuits doit être positif."
        );
    }

    $tarifTaxe = 2000;

    // La taxe est limitée aux 7 premières nuits.
    $nuitsTaxees = min($nombreNuits, 7);

    return $adultes * $tarifTaxe * $nuitsTaxees;
}
// calcul acompte
public function calculerAcompte(
    int $net,
    string $dateArrivee,
    ?string $jour = null
): int {

    if ($net < 0) {
        throw new \InvalidArgumentException(
            "Le montant net ne peut pas être négatif."
        );
    }

    $aujourdHui = new \DateTimeImmutable($jour ?? 'today');
    $arrivee = new \DateTimeImmutable($dateArrivee);

    $joursRestants = (int) $aujourdHui->diff($arrivee)->format('%r%a');

    // Si l'arrivée est dans moins de 7 jours,
    // le net entier est exigé.
    if ($joursRestants < 7) {
        return $net;
    }

    // Calcul de 30 % du net.
    $acompte = $net * 0.30;

    // Arrondi au millier d'ariary supérieur.
    $acompte = (int) (ceil($acompte / 1000) * 1000);

    // L'acompte ne doit jamais dépasser le net.
    return min($acompte, $net);
}
}