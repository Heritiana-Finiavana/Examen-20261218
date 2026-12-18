<?php

namespace Bungalows;

class Validation
{
    public static function validerDemande(
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants,
        int $capacite,
        string $aujourdhui
    ) {
        $erreurFormat = self::validerFormatDates($arrivee, $depart, $aujourdhui);
        if ($erreurFormat !== null) {
            return [$erreurFormat];
        }
        return array_merge(self::validerR1($arrivee, $depart, $aujourdhui), self::validerR3($adultes, $enfants, $capacite), self::validerR4($arrivee, $depart, $adultes));
    }

    public static function validerFormatDates(string $arrivee, string $depart, string $aujourdhui): ?string
    {
        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null) {
            return 'Les dates doivent être des dates réelles au format AAAA-MM-JJ.';
        }

        if (Dates::lire($aujourdhui) === null) {
            return 'La date du jour (simulation) doit être une date réelle au format AAAA-MM-JJ.';
        }

        return null;
    }

    public static function validerR1(string $arrivee, string $depart, string $aujourdhui): array
    {
        $erreurs = [];

        if ($arrivee < $aujourdhui) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        if ($depart <= $arrivee) {
            $erreurs[] = "La date de départ doit être strictement après la date d'arrivée.";
        }

        return $erreurs;
    }

    public static function validerR3(int $adultes, int $enfants, int $capacite): array
    {
        $enfantsValides = max(0, $enfants);
        $placesEnfants = intdiv($enfantsValides + 1, 2);
        $placesRequises = max(0, $adultes) + $placesEnfants;

        if ($placesRequises > $capacite) {
            return [
                "Capacité dépassée : {$placesRequises} places requises ({$adultes} adulte(s) et {$enfantsValides} enfant(s)) pour {$capacite} places disponibles.",
            ];
        }

        return [];
    }

    public static function validerR4(string $arrivee, string $depart, int $adultes): array
    {
        $erreurs = [];

        if ($depart > $arrivee) {
            $nuits = Dates::ecartJours($arrivee, $depart);
            if ($nuits > 30) {
                $erreurs[] = "Un séjour ne peut pas dépasser 30 nuits (actuellement {$nuits} nuits).";
            }
        }

        if ($adultes < 1) {
            $erreurs[] = 'Il faut au moins un adulte pour effectuer une réservation.';
        }

        return $erreurs;
    }
}
