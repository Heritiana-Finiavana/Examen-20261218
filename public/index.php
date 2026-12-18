<?php

declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;
use PDO;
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

Flight::route('GET /', fn() => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus

function traiterDevis(): void
{
    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
    $stmt->execute([':id' => $saisie['id_bungalow']]);
    $bungalow = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$bungalow) {
        page([
            'saisie' => $saisie,
            'resultat' => [
                'erreurs' => ['Le bungalow sélectionné est inexistant.'],
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ],
        ]);
        return;
    }

    $erreurs = Validation::validerDemande(
        $saisie['arrivee'],
        $saisie['depart'],
        $saisie['adultes'],
        $saisie['enfants'],
        (int) $bungalow['capacite'],
        $jour
    );

    if (!empty($erreurs)) {
        page([
            'saisie' => $saisie,
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ],
        ]);
        return;
    }

    page([
        'saisie' => $saisie,
        'message' => [
            'type' => 'ok',
            'texte' => 'Demande acceptable (validation R1, R3, R4 OK).',
        ],
    ]);
}

Flight::route('POST /devis', 'traiterDevis');


//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation



//   POST /devis          calcule et affiche le devis, ou les refus
function verificationDisponibilite(PDO $db, array $demande): array
{

    $libre = Disponibilite::estDisponible(
        $db,
        $demande['id_bungalow'],
        $demande['arrivee'],
        $demande['depart']
    );

    if (!$libre) {
        return ['Le bungalow n\'est pas disponible pour ces dates.'];
    }

    return [];
}

Flight::route('POST /devis', function () {
    $d = demande();
    $db = Base::ouvrir();

    $erreurs = verificationDisponibilite($db, $d);

    if (!empty($erreurs)) {
        page([
            'saisie' => $d,
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ],
        ]);
        return;
    }

    page([
        'saisie' => $d,
        'resultat' => [
            'erreurs' => [],
            'lignes' => [],
            'detail' => [],
            'reservable' => true,
        ],
        'message' => [
            'type' => 'ok',
            'texte' => 'Demande acceptable (disponibilité vérifiée).',
        ],
    ]);
});

Flight::start();