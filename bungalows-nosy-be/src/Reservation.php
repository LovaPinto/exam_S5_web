<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Bungalows\Validation;
use Bungalows\Controller\ReservationController;
use Tarification;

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

    //calculer le nombre de nuits entre deux dates
    public static function nombreNuits(string $arrivee, string $depart): int
    {
    $dateArrivee = new DateTime($arrivee);
    $dateDepart = new DateTime($depart);

    $difference = $dateArrivee->diff($dateDepart);

    return $difference->days;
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

    //remise ne se cumulent pas
    public function ne_se_cumulent_pas(int $sousTotal,float $taxe,float $remiseLongueDuree): int {
    if ($sousTotal < 0 || $taxe < 0 || $remiseLongueDuree < 0) {
        throw new \InvalidArgumentException("Valeur invalide.");
    }
    // Choisir le pourcentage le plus élevé.
    // En cas d'égalité, la longue durée est prioritaire.
    if ($remiseLongueDuree >= $taxe) {
        $pourcentage = $remiseLongueDuree;
    } else {
        $pourcentage = $taxe;
    }

    // Calcul et arrondi à l'ariary le plus proche.
    return (int) round(
        $sousTotal * $pourcentage / 100,
        0,
        PHP_ROUND_HALF_UP
    );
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
    string $dateArrivee
): int {

    if ($net < 0) {
        throw new \InvalidArgumentException(
            "Le montant net ne peut pas être négatif."
        );
    }

    $aujourdHui = new \DateTimeImmutable('today');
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
