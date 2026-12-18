<?php

namespace Bungalows;

use PDO;

final class Disponibilite
{

    public static function aDesReservationsEnConflit(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerReservationId = null): bool
    {
        $sql = '
            SELECT COUNT(*)
            FROM reservation
            WHERE id_bungalow = :id_bungalow
              AND statut = \'CONFIRMEE\'
              AND arrivee < :depart
              AND depart > :arrivee
        ';
        if ($ignorerReservationId !== null) {
            $sql .= ' AND id != :ignorer_id';
        }

        $stmt = $db->prepare($sql);

        $params = [
            ':id_bungalow' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
        ];

        if ($ignorerReservationId !== null) {
            $sql .= ' AND id != :ignorer_id';
            $params[':ignorer_id'] = $ignorerReservationId;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public static function aDesFermeturesEnConflit(PDO $db, int $idBungalow, string $arrivee, string $depart): bool
    {
        $sql = '
            SELECT COUNT(*)
            FROM fermeture
            WHERE id_bungalow = :id_bungalow
              AND debut < :depart
              AND fin > :arrivee
        ';

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':id_bungalow' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public static function estDisponible(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerReservationId = null): bool
    {
        if (self::aDesReservationsEnConflit($db, $idBungalow, $arrivee, $depart, $ignorerReservationId)) {
            return false;
        }

        if (self::aDesFermeturesEnConflit($db, $idBungalow, $arrivee, $depart)) {
            return false;
        }

        return true;
    }
}