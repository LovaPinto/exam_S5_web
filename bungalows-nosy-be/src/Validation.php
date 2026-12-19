<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    // R1 : Validation des dates.
    public static function validerDates(
        string $arrivee,
        string $depart,
        string $jour
    ): array
    {
        if (
            Dates::lire($arrivee) === null ||
            Dates::lire($depart) === null ||
            Dates::lire($jour) === null
        ) {
            return ['Date invalide.'];
        }

        if ($arrivee < $jour) {
            return ['La date d’arrivée est dans le passé.'];
        }

        if ($depart <= $arrivee) {
            return ['Le départ doit être après l’arrivée.'];
        }

        return [];
    }

    // R3 : Validation de la capacité.
    public static function validerCapacite(
        int $adultes,
        int $enfants,
        int $capacite
    ): array
    {
        if ($adultes < 0 || $enfants < 0) {
            return ['Le nombre de personnes ne peut pas être négatif.'];
        }

        $places = $adultes + intdiv($enfants + 1, 2);

        if ($places > $capacite) {
            return [
                "Capacité du bungalow dépassée : "
                . "$places places nécessaires pour $capacite places disponibles."
            ];
        }

        return [];
    }

    // R4 : Validation de la durée et du nombre d'adultes.
    public static function validerDureeAdultes(
        string $arrivee,
        string $depart,
        int $adultes
    ): array
    {
        $erreurs = [];

        // Calculer le nombre de nuits.
        $nuits = Dates::ecartJours($arrivee, $depart);

        // Vérifier la durée maximale.
        if ($nuits > 30) {
            $erreurs[] =
                'Le séjour ne doit pas dépasser 30 nuits.';
        }

        // Vérifier la présence d'un adulte.
        if ($adultes < 1) {
            $erreurs[] =
                'Il faut au moins un adulte.';
        }

        return $erreurs;
    }
}