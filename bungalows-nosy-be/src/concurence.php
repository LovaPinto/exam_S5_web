<?php
declare(strict_types=1);

function demonstrerDeuxInsertionsChevauchantes(): array
{
    $chemin = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');

    if ($chemin === false) {
        throw new RuntimeException(
            'Impossible de créer la base de test temporaire.'
        );
    }

    $initialisation = null;
    $connexion1 = null;
    $connexion2 = null;

    try {
        $schema = file_get_contents(__DIR__ . '/../schema.sql');

        if ($schema === false) {
            throw new RuntimeException(
                'Impossible de lire le schéma SQLite.'
            );
        }

        $initialisation = new PDO('sqlite:' . $chemin);
        $initialisation->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
        $initialisation->exec($schema);
        $initialisation->exec(
            "INSERT INTO bungalow (id, nom, capacite, prix_base)
             VALUES (1, 'Bungalow de test', 2, 100000)"
        );

        $connexion1 = new PDO('sqlite:' . $chemin);
        $connexion2 = new PDO('sqlite:' . $chemin);

        foreach ([$connexion1, $connexion2] as $connexion) {
            $connexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );
            $connexion->exec('PRAGMA foreign_keys = ON');
        }

        $arrivee = '2027-06-01';
        $depart = '2027-06-05';
        $sqlDisponibilite = "
            SELECT COUNT(*)
            FROM reservation
            WHERE id_bungalow = 1
              AND statut = 'CONFIRMEE'
              AND arrivee < :depart
              AND depart > :arrivee
        ";

        $verifierDisponible = static function (PDO $connexion) use (
            $sqlDisponibilite,
            $arrivee,
            $depart
        ): bool {
            $stmt = $connexion->prepare($sqlDisponibilite);
            $stmt->execute([
                'arrivee' => $arrivee,
                'depart' => $depart,
            ]);

            return (int) $stmt->fetchColumn() === 0;
        };

        // Les deux connexions vérifient avant qu'une réservation soit insérée.
        $disponible1 = $verifierDisponible($connexion1);
        $disponible2 = $verifierDisponible($connexion2);

        if (!$disponible1 || !$disponible2) {
            throw new RuntimeException(
                'La période de test devrait être disponible au départ.'
            );
        }

        $sqlInsertion = "
            INSERT INTO reservation (
                id_bungalow,
                nom_client,
                email,
                arrivee,
                depart,
                adultes,
                enfants,
                statut,
                net,
                taxe,
                verse,
                cree_le
            ) VALUES (
                1,
                :nom_client,
                :email,
                :arrivee,
                :depart,
                1,
                0,
                'CONFIRMEE',
                400000,
                8000,
                120000,
                '2026-12-18'
            )
        ";

        foreach (
            [
                [$connexion1, 'Client test 1', 'test1@example.mg'],
                [$connexion2, 'Client test 2', 'test2@example.mg'],
            ] as [$connexion, $nom, $email]
        ) {
            $stmt = $connexion->prepare($sqlInsertion);
            $stmt->execute([
                'nom_client' => $nom,
                'email' => $email,
                'arrivee' => $arrivee,
                'depart' => $depart,
            ]);
        }

        $nombreReservations = (int) $connexion1->query(
            "SELECT COUNT(*)
             FROM reservation
             WHERE id_bungalow = 1
               AND statut = 'CONFIRMEE'
               AND arrivee < '$depart'
               AND depart > '$arrivee'"
        )->fetchColumn();

        return [
            'connexion_1_disponible_avant_insertion' => $disponible1,
            'connexion_2_disponible_avant_insertion' => $disponible2,
            'insertions_effectuees' => 2,
            'reservations_chevauchantes' => $nombreReservations,
        ];
    } finally {
        unset($connexion, $stmt, $verifierDisponible);
        $connexion1 = null;
        $connexion2 = null;
        $initialisation = null;

        if (is_file($chemin) && !unlink($chemin)) {
            throw new RuntimeException(
                'Impossible de supprimer la base de test temporaire.'
            );
        }
    }
}

if (
    PHP_SAPI === 'cli'
    && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__
) {
    echo json_encode(
        demonstrerDeuxInsertionsChevauchantes(),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    ) . PHP_EOL;
}