<?php

namespace App\Models;

use Flight;

class TrajetModel
{
    public static function all(): array
    {
        $sql = 'SELECT tr.id, d.nom AS depot, z.nom AS zone, tr.distance_km
                FROM trajet tr
                JOIN depot d ON d.id = tr.depot_id
                JOIN zone_livraison z ON z.id = tr.zone_id
                ORDER BY d.nom, z.nom';
        return Flight::db()->query($sql)->fetchAll();
    }
}
