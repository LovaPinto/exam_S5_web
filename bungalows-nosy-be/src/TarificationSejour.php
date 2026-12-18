<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class TarificationSejour
{
    // R5 : Déterminer le coefficient de saison.
    public static function coefficientSaison(string $date): int
    {
        $moisJour = (int) (
            new DateTimeImmutable($date)
        )->format('md');

        // Haute saison.
        if (
            ($moisJour >= 715 && $moisJour <= 915)
            || $moisJour >= 1215
            || $moisJour <= 105
        ) {
            return 150;
        }

        // Moyenne saison.
        if (
            ($moisJour >= 501 && $moisJour <= 714)
            || ($moisJour >= 916 && $moisJour <= 1130)
        ) {
            return 120;
        }

        // Basse saison.
        return 100;
    }

    // R5 : Calculer le prix d'une nuit.
    public static function prixNuit(
        int $prixBase,
        string $date
    ): int
    {
        $saison = self::coefficientSaison($date);

        return intdiv(
            $prixBase * $saison + 50,
            100
        );
    }
}