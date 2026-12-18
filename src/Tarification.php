<?php

namespace Bungalows;

use PDO;
use DateTimeImmutable;
use DateTimeZone;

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

    public static function calculerRemise(int $sousTotal, int $nbNuits, int $sejoursTermines, bool $aHauteSaison): array
    {

        $pctDuree = self::pourcentageLongueDuree($nbNuits);
        $pctFidelite = self::pourcentageFidelite($sejoursTermines, $aHauteSaison);

        if ($pctDuree === 0 && $pctFidelite === 0) {
            return ['type' => 'aucune', 'pct' => 0, 'montant' => 0];
        }

        if ($pctDuree >= $pctFidelite) {
            $pct = $pctDuree;
            $type = "longue duree {$pct} %";
        } else {
            $pct = $pctFidelite;
            $type = "fidelite {$pct} %";
        }

        $total = intdiv($sousTotal * $pct + 50, 100);

        return [
            'type' => $type,
            'pct' => $pct,
            'montant' => $total
        ];
    }

    public static function calculerTaxe(int $nbNuits, int $adultes): int

    {

        if ($nbNuits < 0) {
            $nuitsTaxables = 0;
        } elseif ($nbNuits > 7) {
            $nuitsTaxables = 7;
        } else {
            $nuitsTaxables = $nbNuits;
        }

        if ($adultes < 0) {
            $adultesTaxables = 0;
        } else {
            $adultesTaxables = $adultes;
        }

        return 2000 * $adultesTaxables * $nuitsTaxables;
    }

    
    public static function calculerAcompte(int $net, string $arrivee, string $jour): int
    {
        if ($net <= 0) {
            return 0;
        }

        $utc = new DateTimeZone('UTC');
        $dJour = DateTimeImmutable::createFromFormat('!Y-m-d', $jour, $utc);
        $dArrivee = DateTimeImmutable::createFromFormat('!Y-m-d', $arrivee, $utc);

        if ($dJour === false || $dArrivee === false) {
            return $net;
        }

        $joursAvantArrivee = intdiv($dArrivee->getTimestamp() - $dJour->getTimestamp(), 86400);

        if ($joursAvantArrivee < 7) {
            return $net;
        }

        $acompte = intdiv($net * 30 + 99999, 100000) * 1000;

        return min($net, $acompte);
    }
}