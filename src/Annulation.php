<?php

declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    public static function pourcentagePenalite(int $joursAvant, bool $hauteSaison = false): int
    {
        $multiplicateur = $hauteSaison ? 2 : 1;

        if ($joursAvant >= 14 * $multiplicateur) {
            return 0;
        }
        if ($joursAvant >= 7 * $multiplicateur) {
            return 30;
        }
        if ($joursAvant >= 2 * $multiplicateur) {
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
        $hauteSaison = Tarification::coefficientSaison($arrivee) === 150;
        $pourcentage = self::pourcentagePenalite($joursAvant, $hauteSaison);

        $penalite = intdiv($net * $pourcentage + 50, 100);
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        return [
            'jours_avant'   => $joursAvant,
            'haute_saison'  => $hauteSaison,
            'pourcentage'   => $pourcentage,
            'penalite'      => $penalite,
            'remboursement' => $remboursement,
            'reste_du'      => $resteDu,
        ];
    }

    public static function annulerReservation(PDO $db, int $idReservation, string $dateAnnulation): array
    {
        if (Dates::lire($dateAnnulation) === null) {
            return ['ok' => false, 'message' => "La date d'annulation est invalide."];
        }

        $stmt = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $stmt->execute([':id' => $idReservation]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reservation) {
            return ['ok' => false, 'message' => "Refus d'annulation : réservation #{$idReservation} inconnue."];
        }

        if ($reservation['statut'] === 'ANNULEE') {
            return ['ok' => false, 'message' => "Refus d'annulation : la réservation #{$idReservation} est déjà annulée."];
        }

        if ($dateAnnulation >= $reservation['depart']) {
            return ['ok' => false, 'message' => "Refus d'annulation : le séjour est déjà terminé (date d'annulation égale ou postérieure au départ)."];
        }

        $calcul = self::calculer(
            $reservation['arrivee'],
            $dateAnnulation,
            (int) $reservation['net'],
            (int) $reservation['verse']
        );

        $update = $db->prepare("
            UPDATE reservation
            SET statut = 'ANNULEE',
                penalite = :penalite,
                remboursement = :remboursement,
                annulee_le = :annulee_le
            WHERE id = :id
        ");
        $update->execute([
            ':penalite'      => $calcul['penalite'],
            ':remboursement' => $calcul['remboursement'],
            ':annulee_le'    => $dateAnnulation,
            ':id'            => $idReservation,
        ]);

        $saisonTxt = $calcul['haute_saison'] ? ' (haute saison, seuils doublés)' : '';
        $message = sprintf(
            'Réservation #%d annulée%s : pénalité %d%% (%s Ar), remboursement %s Ar, reste dû %s Ar.',
            $idReservation,
            $saisonTxt,
            $calcul['pourcentage'],
            number_format($calcul['penalite'], 0, ',', ' '),
            number_format($calcul['remboursement'], 0, ',', ' '),
            number_format($calcul['reste_du'], 0, ',', ' ')
        );

        return ['ok' => true, 'message' => $message];
    }
}
