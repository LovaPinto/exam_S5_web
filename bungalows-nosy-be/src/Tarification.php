<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use DateTimeImmutable;

final class Tarification
{
    // R8 : Pourcentage de remise de longue durée.
    public static function tauxLongueDuree(int $nombreNuits): int
    {
        if ($nombreNuits >= 14) {
            return 15;
        }

        if ($nombreNuits >= 7) {
            return 10;
        }

        return 0;
    }

    // R9 : Compter les séjours terminés du client.
    public static function nombreSejoursTermines(
        PDO $db,
        string $email,
        string $jour
    ): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
            AND statut = 'CONFIRMEE'
            AND depart <= :jour
        ";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            'email' => trim($email),
            'jour' => $jour
        ]);

        return (int) $stmt->fetchColumn();
    }

    // R9 : Pourcentage de remise de fidélité.
    public static function tauxFidelite(
        int $nombreSejours,
        bool $hauteSaison
    ): int
    {
        // La fidélité ne s'applique pas en haute saison.
        if ($hauteSaison) {
            return 0;
        }

        if ($nombreSejours >= 5) {
            return 8;
        }

        if ($nombreSejours >= 2) {
            return 5;
        }

        return 0;
    }

    // R10 : Choisir la remise la plus avantageuse.
    public static function choisirRemise(
        int $sousTotal,
        int $tauxDuree,
        int $tauxFidelite
    ): array
    {
        $type = 'Aucune';
        $taux = 0;

        // En cas d'égalité, priorité à la longue durée.
        if ($tauxDuree >= $tauxFidelite && $tauxDuree > 0) {

            $type = 'Longue durée';
            $taux = $tauxDuree;

        } elseif ($tauxFidelite > 0) {

            $type = 'Fidélité';
            $taux = $tauxFidelite;
        }

        // Arrondi à l'ariary le plus proche.
        $montant = intdiv(
            $sousTotal * $taux + 50,
            100
        );

        return [
            'type' => $type,
            'taux' => $taux,
            'montant' => $montant
        ];
    }

    // R11 : Calcul de la taxe de séjour.
    public static function calculerTaxeSejour(
        int $adultes,
        int $nombreNuits
    ): int
    {
        $nuitsTaxees = min($nombreNuits, 7);

        return $adultes * 2000 * $nuitsTaxees;
    }

    // R12 : Calcul de l'acompte.
    public static function calculerAcompte(
        int $net,
        string $arrivee,
        string $jour
    ): int
    {
        $dateJour = new DateTimeImmutable($jour);
        $dateArrivee = new DateTimeImmutable($arrivee);

        $joursRestants = (int) $dateJour
            ->diff($dateArrivee)
            ->format('%r%a');

        // Si l'arrivée est dans moins de 7 jours,
        // le client doit payer tout le net.
        if ($joursRestants < 7) {
            return $net;
        }

        // 30 % du net, arrondi au millier supérieur.
        $acompte = intdiv(
            $net * 30 + 99999,
            100000
        ) * 1000;

        // L'acompte ne dépasse jamais le net.
        return min($acompte, $net);
    }

    // Calcul financier complet du devis.
    public static function calculer(
        PDO $db,
        int $sousTotal,
        int $nombreNuits,
        int $adultes,
        string $email,
        string $arrivee,
        string $jour,
        bool $hauteSaison
    ): array
    {
        // R8
        $tauxDuree = self::tauxLongueDuree(
            $nombreNuits
        );

        // R9
        $nombreSejours = self::nombreSejoursTermines(
            $db,
            $email,
            $jour
        );

        $tauxFidelite = self::tauxFidelite(
            $nombreSejours,
            $hauteSaison
        );

        // R10
        $remise = self::choisirRemise(
            $sousTotal,
            $tauxDuree,
            $tauxFidelite
        );

        $net = $sousTotal - $remise['montant'];

        // R11
        $taxe = self::calculerTaxeSejour(
            $adultes,
            $nombreNuits
        );

        $total = $net + $taxe;

        // R12
        $acompte = self::calculerAcompte(
            $net,
            $arrivee,
            $jour
        );

        return [
            'nombre_sejours' => $nombreSejours,
            'taux_duree' => $tauxDuree,
            'taux_fidelite' => $tauxFidelite,
            'type_remise' => $remise['type'],
            'taux_remise' => $remise['taux'],
            'montant_remise' => $remise['montant'],
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte
        ];
    }
}