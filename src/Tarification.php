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
class Tarification
{
    public static function saison(string $nuit): string
    {
        $mmjj = substr($nuit, 5, 5);

        // Haute saison : 15 juillet - 15 septembre, et 15 décembre - 5 janvier
        if (
            ($mmjj >= '07-15' && $mmjj <= '09-15')
            || $mmjj >= '12-15'
            || $mmjj <= '01-05'
        ) {
            return 'haute';
        }

        // Moyenne saison : 1er mai - 14 juillet, et 16 septembre - 30 novembre
        if (
            ($mmjj >= '05-01' && $mmjj <= '07-14')
            || ($mmjj >= '09-16' && $mmjj <= '11-30')
        ) {
            return 'moyenne';
        }

        // Basse saison : le reste (6 janvier - 30 avril, 1er décembre - 14 décembre)
        return 'basse';
    }

    public static function coefficientSaison(string $nuit): int
    {
        return match (self::saison($nuit)) {
            'haute' => 150,
            'moyenne' => 120,
            default => 100,
        };
    }

    public static function estWeekEnd(string $nuit): bool
    {
        $jourSemaine = (int) Dates::lire($nuit)->format('N');
        return $jourSemaine === 5 || $jourSemaine === 6;
    }

    public static function coefficientWeekEnd(string $nuit): int
    {
        return self::estWeekEnd($nuit) ? 120 : 100;
    }

    public static function prixNuit(int $tarifBase, string $nuit): int
    {
        $saison = self::coefficientSaison($nuit);
        $weekEnd = self::coefficientWeekEnd($nuit);

        return intdiv($tarifBase * $saison * $weekEnd + 5000, 10000);
    }

    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $minimum = 1;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $mmjj = substr($nuit, 5, 5);

            // Noël / Nouvel An : 24 décembre au 1er janvier inclus -> 5 nuits min (on s'arrête tout de suite)
            if ($mmjj >= '12-24' || $mmjj === '01-01') {
                return 5;
            }

            // Haute saison -> 3 nuits min
            if (self::saison($nuit) === 'haute') {
                $minimum = 3;
            }
        }

        return $minimum;
    }

    public static function validerR7(string $arrivee, string $depart): ?string
    {
        $nuits = Dates::ecartJours($arrivee, $depart);
        $minimum = self::sejourMinimal($arrivee, $depart);

        if ($nuits < $minimum) {
            return "Séjour trop court : {$minimum} nuit(s) minimum exigée(s) pour cette période ({$nuits} demandée(s)).";
        }

        return null;
    }

    public static function calculerNuits(int $tarifBase, string $arrivee, string $depart): array
    {
        $detail = [];
        $sousTotal = 0;
        $contientHauteSaison = false;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $saison = self::saison($nuit);
            $weekEnd = self::estWeekEnd($nuit);
            $prix = self::prixNuit($tarifBase, $nuit);

            if ($saison === 'haute') {
                $contientHauteSaison = true;
            }

            $detail[] = [
                'date'     => $nuit,
                'saison'   => $saison,
                'week_end' => $weekEnd,
                'prix'     => $prix,
            ];

            $sousTotal += $prix;
        }

        return [
            'nuits'                 => $detail,
            'sous_total'            => $sousTotal,
            'contient_haute_saison' => $contientHauteSaison,
        ];
    }
}
