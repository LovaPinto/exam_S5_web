<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class TarificationSejour
{
    // R5 : Coefficient de saison.
    public static function coefficientSaison(string $date): int
    {
        $moisJour = (int) (
            new DateTimeImmutable($date)
        )->format('md');

        if (
            ($moisJour >= 715 && $moisJour <= 915)
            || $moisJour >= 1215
            || $moisJour <= 105
        ) {
            return 150;
        }

        if (
            ($moisJour >= 501 && $moisJour <= 714)
            || ($moisJour >= 916 && $moisJour <= 1130)
        ) {
            return 120;
        }

        return 100;
    }

    // R6 : Coefficient du week-end.
    public static function coefficientWeekend(string $date): int
    {
        $jour = (int) (
            new DateTimeImmutable($date)
        )->format('N');

        return ($jour === 5 || $jour === 6)
            ? 120
            : 100;
    }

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

    // Liste des nuits du séjour.
    // La date de départ est exclue.
    public static function nuits(
        string $arrivee,
        string $depart
    ): array
    {
        $nuits = [];

        $date = new DateTimeImmutable($arrivee);
        $fin = new DateTimeImmutable($depart);

        while ($date < $fin) {

            $nuits[] = $date->format('Y-m-d');

            $date = $date->modify('+1 day');
        }

        return $nuits;
    }

    // R7 : Durée minimale du séjour.
    public static function dureeMinimale(
        string $arrivee,
        string $depart
    ): int
    {
        $minimum = 1;

        $nuits = self::nuits($arrivee, $depart);

        foreach ($nuits as $nuit) {

            $moisJour = (int) (
                new DateTimeImmutable($nuit)
            )->format('md');

            // Noël et Nouvel An : 5 nuits minimum.
            if ($moisJour >= 1224 || $moisJour === 101) {
                return 5;
            }

            // Haute saison : 3 nuits minimum.
            if (self::coefficientSaison($nuit) === 150) {
                $minimum = 3;
            }
        }

        return $minimum;
    }

    // R7 : Validation de la durée minimale.
    public static function validerDureeMinimale(
        string $arrivee,
        string $depart
    ): array
    {
        $nombreNuits = count(
            self::nuits($arrivee, $depart)
        );

        $minimum = self::dureeMinimale(
            $arrivee,
            $depart
        );

        if ($nombreNuits < $minimum) {

            return [
                "Le séjour doit durer au moins "
                . "$minimum nuits pour cette période."
            ];
        }

        return [];
    }

    // Vérifier si au moins une nuit est en haute saison.
    // Réutilisable par R9 (fidélité) du binôme.
    public static function contientHauteSaison(
        string $arrivee,
        string $depart
    ): bool
    {
        foreach (self::nuits($arrivee, $depart) as $nuit) {

            if (self::coefficientSaison($nuit) === 150) {
                return true;
            }
        }

        return false;
    }

    // Calcul du détail et du sous-total du séjour.
    public static function calculer(
        int $prixBase,
        string $arrivee,
        string $depart
    ): array
    {
        $nuits = self::nuits($arrivee, $depart);

        $detail = [];
        $sousTotal = 0;

        foreach ($nuits as $nuit) {

            $prix = self::prixNuit(
                $prixBase,
                $nuit
            );

            $detail[] = [
                $nuit,
                $prix
            ];

            $sousTotal += $prix;
        }

        return [
            'nombre_nuits' => count($nuits),
            'sous_total' => $sousTotal,
            'detail' => $detail,
            'haute_saison' => self::contientHauteSaison(
                $arrivee,
                $depart
            ),
        ];
    }
}