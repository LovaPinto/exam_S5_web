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
}
