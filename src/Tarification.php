<?php

namespace Bungalows;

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
}
