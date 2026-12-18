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

    // ==================================================
    // R2 : VERIFICATION DE DISPONIBILITE
    // ==================================================

    public function disponibilite(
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

    // ==================================================
    // NIVEAU 3 : RESERVATION
    // A COMPLETER AVEC R15
    // ==================================================

    public function reserver(
        array $saisie,
        string $jour
    ): array
    {
        return [
            'resultat' => null,
            'message' => [
                'type' => 'erreur',
                'texte' => 'Réservation non enregistrée.',
            ],
        ];
    }

    // ==================================================
    // NIVEAU 3 : ANNULATION
    // A COMPLETER AVEC R13 ET R14
    // ==================================================

   public function annuler(int $id, string $jour): array
{
    $refus = static function (string $texte): array {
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

    // Calcul des pénalités R13 et R14.
    $calcul = Annulation::calculer(
        (int) $reservation['net'],
        (int) $reservation['verse'],
        $reservation['arrivee'],
        $jour
    );

    // Annulation logique de la réservation.
    $sql = "
        UPDATE reservation
        SET statut = 'ANNULEE',
            penalite = :penalite,
            remboursement = :remboursement,
            annulee_le = :annulee_le
        WHERE id = :id
          AND statut = 'CONFIRMEE'
    ";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        'penalite' => $calcul['penalite'],
        'remboursement' => $calcul['remboursement'],
        'annulee_le' => $jour,
        'id' => $id
    ]);

    if ($stmt->rowCount() !== 1) {
        return $refus(
            "La réservation ne peut plus être annulée."
        );
    }

    // Construction du résultat pour la vue.
    $resultat = [
        'erreurs' => [],
        'detail' => [],
        'reservable' => false,
        'lignes' => [
            [
                'Réservation',
                '#' . $reservation['id']
            ],
            [
                'Client',
                $reservation['nom_client']
            ],
            [
                'Bungalow',
                $reservation['nom_bungalow']
            ],
            [
                'Arrivée',
                $reservation['arrivee']
            ],
            [
                'Départ',
                $reservation['depart']
            ],
            [
                "Date d'annulation",
                $jour
            ],
            [
                "Jours avant l'arrivée",
                $calcul['jours_avant'] . ' jour(s)'
            ],
            [
                'Haute saison',
                $calcul['haute_saison'] ? 'Oui' : 'Non'
            ],
            [
                'Montant net',
                $calcul['net']
            ],
            [
                'Montant versé',
                $calcul['verse']
            ],
            [
                'Pourcentage de pénalité',
                $calcul['taux'] . ' %'
            ],
            [
                "Pénalité d'annulation",
                $calcul['penalite']
            ],
            [
                'Remboursement',
                $calcul['remboursement']
            ],
            [
                'Reste dû',
                $calcul['reste_du']
            ],
            [
                'Statut',
                'ANNULEE'
            ]
        ]
    ];

    return [
        'resultat' => $resultat,
        'message' => [
            'type' => 'succes',
            'texte' => 'Réservation annulée avec succès.'
        ]
    ];
}
}