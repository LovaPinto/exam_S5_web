<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarification
{
    public static function saison(string $nuit): string
    {
        throw new \BadMethodCallException('Not implemented');
    }

    public static function coefficientSaison(string $nuit): int
    {
        throw new \BadMethodCallException('Not implemented');
    }

    public static function estWeekEnd(string $nuit): bool
    {
        throw new \BadMethodCallException('Not implemented');
    }

    public static function coefficientWeekEnd(string $nuit): int
    {
        throw new \BadMethodCallException('Not implemented');
    }

    public static function prixNuit(int $prixBase, string $nuit): int
    {
        throw new \BadMethodCallException('Not implemented');
    }

    public static function nuitsMinimum(array $nuits): int
    {
        throw new \BadMethodCallException('Not implemented');
    }
}
