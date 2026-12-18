<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;

$tests = [
    [
        'R13 - 14 jours',
        456000, 137000,
        '2027-01-10', '2026-12-27',
        0, 137000, 0
    ],
    [
        'R13 - 7 jours',
        456000, 137000,
        '2027-01-10', '2027-01-03',
        136800, 200, 0
    ],
    [
        'R13 - 5 jours',
        456000, 137000,
        '2027-01-10', '2027-01-05',
        319200, 0, 182200
    ],
    [
        'R14 - 28 jours',
        1458000, 438000,
        '2027-08-10', '2027-07-13',
        0, 438000, 0
    ],
    [
        'R14 - 13 jours',
        1458000, 438000,
        '2027-08-10', '2027-07-28',
        1020600, 0, 582600
    ],
    [
        'R14 - 4 jours',
        1458000, 438000,
        '2027-08-10', '2027-08-06',
        1020600, 0, 582600
    ],
    [
        'R14 - 3 jours',
        1458000, 438000,
        '2027-08-10', '2027-08-07',
        1458000, 0, 1020000
    ]
];

$reussis = 0;
$echecs = 0;

foreach ($tests as $test) {
    [
        $nom,
        $net,
        $verse,
        $arrivee,
        $jour,
        $penalite,
        $remboursement,
        $resteDu
    ] = $test;

    $resultat = Annulation::calculer(
        $net,
        $verse,
        $arrivee,
        $jour
    );

    $correct =
        $resultat['penalite'] === $penalite
        && $resultat['remboursement'] === $remboursement
        && $resultat['reste_du'] === $resteDu;

    if ($correct) {
        echo "[OK] $nom\n";
        $reussis++;
    } else {
        echo "[ECHEC] $nom\n";
        print_r($resultat);
        $echecs++;
    }
}

echo "\nTests réussis : $reussis\n";
echo "Tests échoués : $echecs\n";

exit($echecs > 0 ? 1 : 0);