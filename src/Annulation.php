<?php

declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    public static function pourcentagePenalite(int $joursAvant): int
    {
        if ($joursAvant >= 14) {
            return 0;
        }
        if ($joursAvant >= 7) {
            return 30;
        }
        if ($joursAvant >= 2) {
            return 70;
        }

        return 100;
    }

    public static function calculer(
        string $arrivee,
        string $dateAnnulation,
        int $net,
        int $verse
    ): array {
        $joursAvant = Dates::ecartJours($dateAnnulation, $arrivee);
        $pourcentage = self::pourcentagePenalite($joursAvant);

        $penalite = intdiv($net * $pourcentage + 50, 100);
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        return [
            'jours_avant'   => $joursAvant,
            'pourcentage'   => $pourcentage,
            'penalite'      => $penalite,
            'remboursement' => $remboursement,
            'reste_du'      => $resteDu,
        ];
    }
}
