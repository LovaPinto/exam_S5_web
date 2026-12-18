<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Controller\ReservationController;
use Bungalows\Validation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function () {

    $saisie = demande();
    $jour = jourDuFormulaire();

    // R1 : Validation des dates.
    $erreurs = Validation::validerDates(
        $saisie['arrivee'],
        $saisie['depart'],
        $jour
    );

    // Continuer uniquement si les dates sont valides.
    if (empty($erreurs)) {

        $db = Base::ouvrir();

        $stmt = $db->prepare(
            'SELECT capacite FROM bungalow WHERE id = :id'
        );

        $stmt->execute([
            'id' => $saisie['id_bungalow']
        ]);

        $bungalow = $stmt->fetch();

        // R3 : Contrôle de capacité.
        if ($bungalow === false) {

            $erreurs[] = 'Bungalow inexistant.';

        } else {

            $erreurs = array_merge(
                $erreurs,
                Validation::validerCapacite(
                    $saisie['adultes'],
                    $saisie['enfants'],
                    (int) $bungalow['capacite']
                )
            );
        }

        // R4 : Contrôle de durée et des adultes.
        $erreurs = array_merge(
            $erreurs,
            Validation::validerDureeAdultes(
                $saisie['arrivee'],
                $saisie['depart'],
                $saisie['adultes']
            )
        );
    }

    $resultat = [
        'erreurs' => $erreurs,
        'lignes' => [],
        'detail' => [],
        'reservable' => false
    ];

    if (empty($erreurs)) {

        $resultat['lignes'][] = [
            'Validation R1',
            'Dates valides'
        ];

        $resultat['lignes'][] = [
            'Validation R3',
            'Capacité respectée'
        ];

        $resultat['lignes'][] = [
            'Validation R4',
            'Durée et nombre d’adultes valides'
        ];
    }

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => $resultat
    ]);
});

Flight::route('POST /reserver', fn () => page((new ReservationController(demande(), jourDuFormulaire()))->reserver()));

Flight::route('POST /annuler/@id', fn ($id) => page((new ReservationController(demande(), jourDuFormulaire()))->annuler((int) $id)));

Flight::start();
