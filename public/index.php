<?php

declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';
Flight::set('flight.handle_errors', false);

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\Tarification;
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

function verificationDisponibilite(PDO $db, array $demande): array
{
    $libre = Disponibilite::estDisponible(
        $db,
        $demande['id_bungalow'],
        $demande['arrivee'],
        $demande['depart']
    );

    if (!$libre) {
        return ["Le bungalow n'est pas disponible pour ces dates."];
    }

    return [];
}


function formaterAr(int $montant): string
{
    return number_format($montant, 0, ',', ' ') . ' Ar';
}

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

    // 1. Validation de base : R1, R3, R4
    $erreurs = Validation::validerDemande(
        $saisie['arrivee'],
        $saisie['depart'],
        $saisie['adultes'],
        $saisie['enfants'],
        (int) $bungalow['capacite'],
        $jour
    );

    // 2. R7 (séjour minimal) et R2 (disponibilité) uniquement si la demande est valide
    if (empty($erreurs)) {
        $erreurR7 = Tarification::validerR7($saisie['arrivee'], $saisie['depart']);
        if ($erreurR7 !== null) {
            $erreurs[] = $erreurR7;
        }

        $erreurs = array_merge($erreurs, verificationDisponibilite($db, $saisie));
    }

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



    // 3. Calcul des nuits (R5 + R6)
    $tarifBase = (int) $bungalow['prix_base'];
    $calcul = Tarification::calculerNuits($tarifBase, $saisie['arrivee'], $saisie['depart']);
    $nbNuits = count($calcul['nuits']);
    $sousTotal = (int) $calcul['sous_total'];
    $aHauteSaison = (bool) $calcul['contient_haute_saison'];

    $detail = [];
    foreach ($calcul['nuits'] as $n) {
        $we = $n['week_end'] ? ' (week-end)' : '';
        $detail[] = [
            "{$n['date']} - {$n['saison']}{$we}",
            formaterAr((int) $n['prix']),
        ];
    }

    // 4. Remises, taxe et acompte (R8–R12)
    $sejoursTermines = Tarification::compterSejoursTermines($db, $saisie['email'], $jour);
    $remise = Tarification::calculerRemise($sousTotal, $nbNuits, $sejoursTermines, $aHauteSaison);
    $net = max(0, $sousTotal - $remise['montant']);
    $taxe = Tarification::calculerTaxe($nbNuits, $saisie['adultes']);
    $acompte = Tarification::calculerAcompte($net, $saisie['arrivee'], $jour);
    $total = $net + $taxe;
    $reste = $total - $acompte;

    $lignes = [
        ['Bungalow', $bungalow['nom']],
        ['Nombre de nuits', (string) $nbNuits],
        ['Séjours terminés (client)', (string) $sejoursTermines],
        ['Sous-total hébergement', formaterAr($sousTotal)],
        ['Remise (' . $remise['type'] . ')', '-' . formaterAr($remise['montant'])],
        ['Net hébergement', formaterAr($net)],
        ['Taxe de séjour (R11)', formaterAr($taxe)],
        ['Total à payer', formaterAr($total)],
        ['Acompte à verser (R12)', formaterAr($acompte)],
        ['Reste à payer sur place', formaterAr($reste)],
    ];

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => true,
        ],
        'message' => [
            'type' => 'ok',
            'texte' => 'Devis calculé avec succès (R1–R12).',
        ],
    ]);
}

function construireLignesDevis(array $d, ?int $idReservation = null): array
{
    $lignes = [];
    if ($idReservation !== null) {
        $lignes[] = ['Réservation n°', (string) $idReservation];
    }

    $lignes[] = ['Bungalow', $d['bungalow']['nom']];
    $lignes[] = ['Nombre de nuits', (string) $d['nbNuits']];
    $lignes[] = ['Séjours terminés (client)', (string) $d['sejoursTermines']];
    $lignes[] = ['Sous-total hébergement', formaterAr($d['sousTotal'])];
    $lignes[] = ['Remise (' . $d['remise']['type'] . ')', '-' . formaterAr($d['remise']['montant'])];
    $lignes[] = ['Net hébergement', formaterAr($d['net'])];
    $lignes[] = ['Taxe de séjour (R11)', formaterAr($d['taxe'])];
    $lignes[] = ['Total à payer', formaterAr($d['total'])];
    $lignes[] = [$idReservation !== null ? 'Acompte versé (R12)' : 'Acompte à verser (R12)', formaterAr($d['acompte'])];
    $lignes[] = ['Reste à payer sur place', formaterAr($d['reste'])];

    return $lignes;
}

function construireDetailNuits(array $calcul): array
{
    $detail = [];
    foreach ($calcul['nuits'] as $n) {
        $we = $n['week_end'] ? ' (week-end)' : '';
        $detail[] = [
            "{$n['date']} - {$n['saison']}{$we}",
            formaterAr((int) $n['prix']),
        ];
    }
    return $detail;
}


function verifierDemandeReservation(PDO $db, array $saisie, string $jour, ?array &$bungalow): array
{
    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
    $stmt->execute([':id' => $saisie['id_bungalow']]);
    $trouve = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$trouve) {
        $bungalow = null;
        return ['Le bungalow sélectionné est inexistant.'];
    }

    $bungalow = $trouve;

    // R1, R3, R4
    $erreurs = Validation::validerDemande(
        $saisie['arrivee'],
        $saisie['depart'],
        $saisie['adultes'],
        $saisie['enfants'],
        (int) $bungalow['capacite'],
        $jour
    );

    if (!empty($erreurs)) {
        return $erreurs;
    }

    // R7 et R2
    $erreurR7 = Tarification::validerR7($saisie['arrivee'], $saisie['depart']);
    if ($erreurR7 !== null) {
        $erreurs[] = $erreurR7;
    }

    return array_merge($erreurs, verificationDisponibilite($db, $saisie));
}

/**
 * Calcule le détail des nuits, remises, taxe et acompte (R5-R12).
 */
function calculerMontantsReservation(PDO $db, array $bungalow, array $saisie, string $jour): array
{
    $calcul = Tarification::calculerNuits(
        (int) $bungalow['prix_base'],
        $saisie['arrivee'],
        $saisie['depart']
    );
    $nbNuits = count($calcul['nuits']);
    $sousTotal = (int) $calcul['sous_total'];
    $aHauteSaison = (bool) $calcul['contient_haute_saison'];

    $sejoursTermines = Tarification::compterSejoursTermines($db, $saisie['email'], $jour);
    $remise = Tarification::calculerRemise($sousTotal, $nbNuits, $sejoursTermines, $aHauteSaison);
    $net = max(0, $sousTotal - $remise['montant']);
    $taxe = Tarification::calculerTaxe($nbNuits, $saisie['adultes']);
    $acompte = Tarification::calculerAcompte($net, $saisie['arrivee'], $jour);
    $total = $net + $taxe;
    $reste = $total - $acompte;

    return [
        'bungalow' => $bungalow,
        'calcul' => $calcul,
        'nbNuits' => $nbNuits,
        'sousTotal' => $sousTotal,
        'sejoursTermines' => $sejoursTermines,
        'remise' => $remise,
        'net' => $net,
        'taxe' => $taxe,
        'acompte' => $acompte,
        'total' => $total,
        'reste' => $reste,
    ];
}

/**
 * Insère la réservation confirmée avec l'acompte comme somme versée.
 */
function insererReservationConfirmee(PDO $db, array $bungalow, array $saisie, array $montants, string $jour): int
{
    $ins = $db->prepare('
        INSERT INTO reservation (
            id_bungalow, nom_client, email, arrivee, depart,
            adultes, enfants, statut, net, taxe, verse, cree_le
        ) VALUES (
            :id_bungalow, :nom_client, :email, :arrivee, :depart,
            :adultes, :enfants, \'CONFIRMEE\', :net, :taxe, :verse, :cree_le
        )
    ');
    $ins->execute([
        ':id_bungalow' => (int) $bungalow['id'],
        ':nom_client' => $saisie['nom_client'] !== '' ? $saisie['nom_client'] : 'Client',
        ':email' => $saisie['email'],
        ':arrivee' => $saisie['arrivee'],
        ':depart' => $saisie['depart'],
        ':adultes' => $saisie['adultes'],
        ':enfants' => $saisie['enfants'],
        ':net' => $montants['net'],
        ':taxe' => $montants['taxe'],
        ':verse' => $montants['acompte'],
        ':cree_le' => $jour,
    ]);

    return (int) $db->lastInsertId();
}

/**
 * R15 : exécute les contrôles, le calcul et l'insertion dans une transaction
 * démarrée par BEGIN IMMEDIATE, terminée par COMMIT ou ROLLBACK dans tous les cas.
 */
function reserverAvecVerrou(PDO $db, array $saisie, string $jour): array
{
    $db->exec('BEGIN IMMEDIATE');

    try {
        $bungalow = null;
        $erreurs = verifierDemandeReservation($db, $saisie, $jour, $bungalow);

        if (!empty($erreurs) || $bungalow === null) {
            $db->exec('ROLLBACK');
            return [
                'ok' => false,
                'erreurs' => $erreurs,
            ];
        }

        $montants = calculerMontantsReservation($db, $bungalow, $saisie, $jour);
        $id = insererReservationConfirmee($db, $bungalow, $saisie, $montants, $jour);
        $db->exec('COMMIT');

        return [
            'ok' => true,
            'erreurs' => [],
            'id' => $id,
            'devis' => $montants,
        ];
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->exec('ROLLBACK');
        }
        throw $e;
    }
}

function traiterReservation(): void
{
    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();
    $db->exec('PRAGMA busy_timeout = 5000');

    $res = reserverAvecVerrou($db, $saisie, $jour);

    if (!$res['ok']) {
        page([
            'saisie' => $saisie,
            'resultat' => [
                'erreurs' => $res['erreurs'],
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ],
            'message' => [
                'type' => 'erreur',
                'texte' => 'Réservation refusée.',
            ],
        ]);
        return;
    }

    $d = $res['devis'];

    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => [],
            'lignes' => construireLignesDevis($d, $res['id']),
            'detail' => construireDetailNuits($d['calcul']),
            'reservable' => true,
        ],
        'message' => [
            'type' => 'ok',
            'texte' => "Réservation #{$res['id']} enregistrée.",
        ],
    ]);
}




Flight::route('POST /devis', 'traiterDevis');

Flight::route('POST /reserver', 'traiterReservation');

Flight::start();
function traiterAnnulation(string $id): void
{
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $resultat = Annulation::annulerReservation($db, (int) $id, $jour);

    page([
        'message' => [
            'type'  => $resultat['ok'] ? 'ok' : 'erreur',
            'texte' => $resultat['message'],
        ],
    ]);
}

Flight::route('POST /annuler/@id', 'traiterAnnulation');


Flight::start();
