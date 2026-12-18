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
        return array_merge(self::validerR1($arrivee, $depart, $aujourdhui));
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
}
