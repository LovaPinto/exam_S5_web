<?php

declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class Annulation
{
    /**
     * Nombre de jours entre l'annulation et l'arrivée.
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
     * R13 : taux de pénalité hors haute saison.
     */
    public static function tauxPenalite(int $jours): int
    {
        if ($jours >= 14) {
            return 0;
        }

        if ($jours >= 7) {
            return 30;
        }

        if ($jours >= 2) {
            return 70;
        }

        return 100;
    }

    /**
     * R13 : calcul des montants de l'annulation.
     */
    public static function calculer(
        int $net,
        int $verse,
        string $arrivee,
        string $jour
    ): array {
        $jours = self::joursAvant($arrivee, $jour);

        $taux = self::tauxPenalite($jours);

        $penalite = intdiv($net * $taux + 50, 100);

        $remboursement = max(0, $verse - $penalite);

        $resteDu = max(0, $penalite - $verse);

        return [
            'jours_avant' => $jours,
            'taux' => $taux,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu
        ];
    }
}