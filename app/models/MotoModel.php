<?php

namespace App\Models;

use Flight;

class MotoModel
{
    public static function all(): array
    {
        $sql = 'SELECT m.*, (SELECT v.montant FROM versement_minimum v
                    WHERE v.moto_id = m.id AND v.date_effet <= CURDATE()
                    ORDER BY v.date_effet DESC LIMIT 1) AS versement_minimum
                FROM moto m ORDER BY m.immatriculation';
        return Flight::db()->query($sql)->fetchAll();
    }

    // Nouvelle valeur à partir d'aujourd'hui : les anciens salaires ne changent pas
    public static function updateVersementMinimum(int $id, float $montant): void
    {
        $st = Flight::db()->prepare('INSERT INTO versement_minimum (moto_id, montant, date_effet) VALUES (?, ?, CURDATE())
            ON DUPLICATE KEY UPDATE montant = VALUES(montant)');
        $st->execute([$id, $montant]);
    }
}
