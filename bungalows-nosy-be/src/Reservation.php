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

    // Niveau 1 et niveau 2 : validation et tarification.
    public function devis(array $saisie, string $jour): array
    {
        // R1 : Validation des dates.
        $erreurs = Validation::validerDates(
            $saisie['arrivee'],
            $saisie['depart'],
            $jour
        );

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

            // R2 et R7 :
            // uniquement si les validations initiales sont correctes.
            if (empty($erreurs)) {

                // R2 : Disponibilité.
                $disponible = $this->disponibilite(
                    $saisie['id_bungalow'],
                    $saisie['arrivee'],
                    $saisie['depart']
                );

                if (!$disponible) {
                    $erreurs[] =
                        'Bungalow indisponible pour cette période.';
                }

                // R7 : Durée minimale du séjour.
                $erreurs = array_merge(
                    $erreurs,
                    TarificationSejour::validerDureeMinimale(
                        $saisie['arrivee'],
                        $saisie['depart']
                    )
                );
            }
        }

        $resultat = [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => false,
        ];

        // Ne calculer les prix que si la demande est valide.
        if (empty($erreurs)) {

            // R5 et R6 : Calcul de la tarification.
            $tarification = TarificationSejour::calculer(
                (int) $bungalow['prix_base'],
                $saisie['arrivee'],
                $saisie['depart']
            );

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
                'Sous-total',
                number_format(
                    $tarification['sous_total'],
                    0,
                    ',',
                    ' '
                ) . ' Ar'
            ];

            // Détail des prix nuit par nuit.
            $resultat['detail'] = $tarification['detail'];

            $resultat['lignes'][] = [
                'Résultat',
                'Demande acceptable'
            ];
        }

        return $resultat;
    }

    // R2 : Vérification de disponibilité.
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

        $stmt->bindValue(':arrivee', $arrivee);
        $stmt->bindValue(':depart', $depart);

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

    // Réservation : à compléter au niveau 3.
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

    // Annulation : à compléter au niveau 3.
    public function annuler(int $id, string $jour): array
    {
        return [
            'resultat' => null,
            'message' => [
                'type' => 'erreur',
                'texte' => 'Annulation non enregistrée.',
            ],
        ];
    }
}