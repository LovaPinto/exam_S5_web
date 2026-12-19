<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    public static function validerDates(
        string $arrivee,
        string $depart,
        string $jour
    ): array
    {
        // R1 : Vérifier que les dates existent.
        if (
            Dates::lire($arrivee) === null ||
            Dates::lire($depart) === null ||
            Dates::lire($jour) === null
        ) {
            return ['Date invalide.'];
        }

        // R1 : L'arrivée ne doit pas être dans le passé.
        if ($arrivee < $jour) {
            return ['La date d’arrivée est dans le passé.'];
        }

        // R1 : Le départ doit être après l'arrivée.
        if ($depart <= $arrivee) {
            return ['Le départ doit être après l’arrivée.'];
        }

        // Aucune erreur.
        return [];
    }
}