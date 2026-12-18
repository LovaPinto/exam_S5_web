<?php

declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class Annulation
{
    /**
     * Nombre de jours avant l'arrivée.
     */
    public static function joursAvant(
        string $arrivee,
        string $jour
    ): int {
        $dateArrivee = new DateTimeImmutable($arrivee);
        $dateAnnulation = new DateTimeImmutable($jour);

        return (int) $dateAnnulation
            ->diff($dateArrivee)
            ->format('%r%a');
    }

    /**
     * R14 : déterminer la saison de la nuit d'arrivée.
     */
    public static function estHauteSaison(
        string $arrivee
    ): bool {
        return TarificationSejour::coefficientSaison(
            $arrivee
        ) === 150;
    }

    /**
     * R13 et R14 : déterminer le taux de pénalité.
     */
    public static function tauxPenalite(
        int $jours,
        bool $hauteSaison = false
    ): int {
        $coefficient = $hauteSaison ? 2 : 1;

        if ($jours >= 14 * $coefficient) {
            return 0;
        }

        if ($jours >= 7 * $coefficient) {
            return 30;
        }

        if ($jours >= 2 * $coefficient) {
            return 70;
        }

        return 100;
    }

    /**
     * Calcul complet de l'annulation.
     */
    public static function calculer(
        int $net,
        int $verse,
        string $arrivee,
        string $jour
    ): array {
        $jours = self::joursAvant($arrivee, $jour);

        $hauteSaison = self::estHauteSaison($arrivee);

        $taux = self::tauxPenalite(
            $jours,
            $hauteSaison
        );

        $penalite = intdiv($net * $taux + 50, 100);

        $remboursement = max(0, $verse - $penalite);

        $resteDu = max(0, $penalite - $verse);

        return [
            'jours_avant' => $jours,
            'haute_saison' => $hauteSaison,
            'taux' => $taux,
            'net' => $net,
            'verse' => $verse,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu
        ];
    }
}