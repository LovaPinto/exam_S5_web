<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Controller\ReservationController;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affichage de la page d'accueil.
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();

    Flight::render('accueil', $extra + [
        'bungalows' => $db->query(
            'SELECT * FROM bungalow ORDER BY id'
        )->fetchAll(),

        'reservations' => $db->query(
            'SELECT r.*, b.nom AS bungalow
             FROM reservation r
             JOIN bungalow b ON b.id = r.id_bungalow
             ORDER BY r.arrivee, r.id'
        )->fetchAll(),

        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/**
 * Récupération des données du formulaire.
 */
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

/**
 * Date du jour utilisée pour la simulation.
 */
function jourDuFormulaire(): string
{
    $jour = (string) (
        Flight::request()->data->jour
        ?: Flight::request()->query->jour
    );

    return $jour !== '' ? $jour : date('Y-m-d');
}

// Page d'accueil.
Flight::route('GET /', fn () => page());

// Niveau 1 : validation et disponibilité.
Flight::route('POST /devis', function () {

    $controller = new ReservationController(
        demande(),
        jourDuFormulaire()
    );

    page($controller->devis());
});

// Réservation : niveau 3.
Flight::route('POST /reserver', function () {

    $controller = new ReservationController(
        demande(),
        jourDuFormulaire()
    );

    page($controller->reserver());
});

// Annulation : niveau 3.
Flight::route('POST /annuler/@id', function ($id) {

    $controller = new ReservationController(
        demande(),
        jourDuFormulaire()
    );

    page($controller->annuler((int) $id));
});

Flight::start();