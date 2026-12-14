<?php

namespace App\Models;

use Flight;

class PanneModel
{
    public static function erreur(array $d): ?string
    {
        if (!$d['date_debut'] || !$d['date_fin'] || $d['date_fin'] < $d['date_debut'])
            return 'Dates de panne invalides.';
        $st = Flight::db()->prepare('SELECT 1 FROM panne_moto WHERE moto_id = ? AND date_debut <= ? AND date_fin >= ?');
        $st->execute([$d['moto_id'], $d['date_fin'], $d['date_debut']]);
        return $st->fetchColumn() ? 'Une panne existe déjà sur cette période.' : null;
    }

    public static function insert(array $data): void
    {
        $sql = 'INSERT INTO panne_moto (moto_id, date_debut, date_fin, motif)
                VALUES (:moto_id, :date_debut, :date_fin, :motif)';
        $st = Flight::db()->prepare($sql);
        $st->execute($data);
    }

    public static function motosDisponibles(string $dateCible): array
    {
        $sql = "SELECT m.id, m.immatriculation, m.modele
                FROM moto m
                WHERE NOT EXISTS (
                    SELECT 1 FROM panne_moto p
                    WHERE p.moto_id = m.id
                      AND :date_cible BETWEEN p.date_debut AND p.date_fin
                )
                ORDER BY m.immatriculation";
        $st = Flight::db()->prepare($sql);
        $st->execute(['date_cible' => $dateCible]);
        return $st->fetchAll();
    }

    // Base : 25 jours travaillés par mois ; une panne à cheval est découpée par mois
    public static function tauxPannesParMois(string $mois): array
    {
        $sql = "SELECT m.immatriculation, m.modele,
       COALESCE(SUM(DATEDIFF(LEAST(p.date_fin, LAST_DAY(?)), GREATEST(p.date_debut, ?)) + 1),0) AS jours_panne,
       LEAST(100, ROUND(COALESCE(SUM(DATEDIFF(LEAST(p.date_fin, LAST_DAY(?)), GREATEST(p.date_debut, ?)) + 1),0) * 100 / 25, 2)) AS taux_panne_pct
FROM moto m
LEFT JOIN panne_moto p ON p.moto_id = m.id AND p.date_debut <= LAST_DAY(?) AND p.date_fin >= ?
GROUP BY m.id ORDER BY m.immatriculation";
        $st = Flight::db()->prepare($sql);
        $st->execute(array_fill(0, 6, $mois . '-01'));
        return $st->fetchAll();
    }
}
