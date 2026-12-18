<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;

$dbFile = __DIR__ . '/data/bungalows.sqlite';

if (!file_exists($dbFile)) {
    fwrite(STDERR, "Base SQLite introuvable : {$dbFile}\n");
    exit(1);
}

$db1 = new PDO('sqlite:' . $dbFile, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$db2 = new PDO('sqlite:' . $dbFile, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$idBungalow = 1;
$arrivee = '2027-04-10';
$depart = '2027-04-12';

$sqlInsert = "
    INSERT INTO reservation (
        id_bungalow, nom_client, email, arrivee, depart,
        adultes, enfants, statut, net, taxe, verse, cree_le
    ) VALUES (
        :id_bungalow, :nom_client, :email, :arrivee, :depart,
        2, 0, 'CONFIRMEE', 360000, 8000, 360000, '2026-12-18'
    )
";

echo "=== (a) Sans verrou : deux connexions vérifient puis insèrent ===\n";
$libre1 = Disponibilite::estDisponible($db1, $idBungalow, $arrivee, $depart);
$libre2 = Disponibilite::estDisponible($db2, $idBungalow, $arrivee, $depart);
echo 'Connexion 1 voit disponible : ' . ($libre1 ? 'OUI' : 'NON') . "\n";
echo 'Connexion 2 voit disponible : ' . ($libre2 ? 'OUI' : 'NON') . "\n";

if ($libre1) {
    $db1->prepare($sqlInsert)->execute([
        ':id_bungalow' => $idBungalow,
        ':nom_client' => 'Rakoto Test A',
        ':email' => 'testA@exemple.mg',
        ':arrivee' => $arrivee,
        ':depart' => $depart,
    ]);
    echo "Connexion 1 : réservation insérée.\n";
}

if ($libre2) {
    $db2->prepare($sqlInsert)->execute([
        ':id_bungalow' => $idBungalow,
        ':nom_client' => 'Rasoa Test B',
        ':email' => 'testB@exemple.mg',
        ':arrivee' => $arrivee,
        ':depart' => $depart,
    ]);
    echo "Connexion 2 : réservation AUSSI insérée -> DOUBLE RÉSERVATION.\n";
}

$db1->exec("DELETE FROM reservation WHERE email IN ('testA@exemple.mg', 'testB@exemple.mg')");

echo "\n=== (b) Avec BEGIN IMMEDIATE : verrou dès le début de la transaction ===\n";
$db1->exec('PRAGMA busy_timeout = 200');
$db2->exec('PRAGMA busy_timeout = 200');

$db1->exec('BEGIN IMMEDIATE');
echo "Connexion 1 : BEGIN IMMEDIATE exécuté (verrou d'écriture actif).\n";

try {
    $db2->exec('BEGIN IMMEDIATE');
    echo "Connexion 2 : BEGIN IMMEDIATE obtenu.\n";
} catch (PDOException $e) {
    echo "Connexion 2 : refusée / bloquée pendant la transaction de Connexion 1 (" . $e->getMessage() . ").\n";
}

$db1->prepare($sqlInsert)->execute([
    ':id_bungalow' => $idBungalow,
    ':nom_client' => 'Rakoto Test A',
    ':email' => 'testA@exemple.mg',
    ':arrivee' => $arrivee,
    ':depart' => $depart,
]);
$db1->exec('COMMIT');
echo "Connexion 1 : COMMIT effectué.\n";

$db2->exec('BEGIN IMMEDIATE');
$libreApresCommit = Disponibilite::estDisponible($db2, $idBungalow, $arrivee, $depart);
echo 'Connexion 2 (après COMMIT de 1) : ' . ($libreApresCommit ? 'DISPONIBLE' : 'REFUSÉE (bungalow déjà réservé)') . "\n";
$db2->exec('COMMIT');

$db1->exec("DELETE FROM reservation WHERE email = 'testA@exemple.mg'");