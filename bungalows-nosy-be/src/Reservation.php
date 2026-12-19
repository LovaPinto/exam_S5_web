<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class ReservationService
{
    public function __construct(private PDO $db)
    {
    }

    public function db(): PDO
    {
        return $this->db;
    }

    public function devis(array $saisie, string $jour): array
    {
        return [
            'erreurs' => [],
            'lignes' => [],
            'detail' => [],
            'reservable' => false,
        ];
    }

    public function reserver(array $saisie, string $jour): array
    {
        return [
            'resultat' => null,
            'message' => [
                'type' => 'erreur',
                'texte' => 'Réservation non enregistrée : à compléter dans ReservationService::reserver().',
            ],
        ];
    }

    public function annuler(int $id, string $jour): array
    {
        return [
            'resultat' => null,
            'message' => [
                'type' => 'erreur',
                'texte' => 'Annulation non enregistrée : à compléter dans ReservationService::annuler().',
            ],
        ];
    }
    //disponibiliter de reservation
    public function disponibilite(int $id_bungalow, string $arrivee, string $depart , string $status = 'CONFIRMEE'): bool
    {
        $sql = 'SELECT COUNT(*) FROM reservation WHERE id_bungalow = :id_bungalow AND
         NOT (depart <= :arrivee OR arrivee >= :depart) AND statut = :status';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_bungalow' => $id_bungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
            ':status' => $status,
        ]);
        return (int) $stmt->fetchColumn() === 0;
    }

}
