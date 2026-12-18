<?php

namespace Bungalows;

use PDO;

final class Tarification
{

    public static function pourcentageLongueDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }
        if ($nbNuits >= 7) {
            return 10;
        }
        return 0;
    }

    public static function compterSejoursTermines(PDO $db, string $email, string $jour): int
    {

        $emailNettoye = strtolower(trim($email));

        if ($emailNettoye === '') {
            return 0;
        }

        $sql = '
            SELECT COUNT(*)
            FROM reservation
            WHERE LOWER(TRIM(email)) = :email
              AND depart <= :jour
              AND statut = \'CONFIRMEE\'
        ';

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':email' => $emailNettoye,
            ':jour' => $jour,
        ]);

        return (int) $stmt->fetchColumn();
    }

    public static function pourcentageFidelite(int $sejoursTermines, bool $aHauteSaison): int
{
    if ($aHauteSaison) {
        return 0;
    }
    if ($sejoursTermines >= 5) {
        return 8;
    }
    if ($sejoursTermines >= 2) {
        return 5;
    }
    return 0;
}
}