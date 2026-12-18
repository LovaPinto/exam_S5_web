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
  // R5 et R6 : Prix d'une nuit.
public static function prixNuit(
    int $prixBase,
    string $date
): int
{
    $saison = self::coefficientSaison($date);

    $weekend = self::coefficientWeekend($date);

    return intdiv(
        $prixBase * $saison * $weekend + 5000,
        10000
    );
}

    // R6 : Coefficient du week-end.
public static function coefficientWeekend(string $date): int
{
    $jour = (int) (
        new DateTimeImmutable($date)
    )->format('N');

    if ($jour === 5 || $jour === 6) {
        return 120;
    }

    return 100;
}



}