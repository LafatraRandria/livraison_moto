<?php

namespace App\Models;

use Flight;

class TourneeModel
{
    // Retourne un message d'erreur, ou null si la tournée est valide
    public static function erreur(array $d): ?string
    {
        $debut = strtotime($d['date_debut']);
        $fin = strtotime($d['date_fin']);
        if (!$debut || !$fin || $fin <= $debut) return 'La fin doit être après le début.';
        if ($d['montant_recette'] < 0 || $d['montant_carburant'] < 0) return 'Les montants doivent être positifs.';
        $jour = date('Y-m-d', $debut);

        if (self::existe('SELECT 1 FROM tournee WHERE (moto_id = ? OR livreur_id = ?) AND date_debut < ? AND date_fin > ?',
                [$d['moto_id'], $d['livreur_id'], $d['date_fin'], $d['date_debut']]))
            return 'La moto ou le livreur est déjà en tournée sur cet horaire.';
        if (self::existe('SELECT 1 FROM tournee WHERE DATE(date_debut) = ? AND ((moto_id = ?) <> (livreur_id = ?))',
                [$jour, $d['moto_id'], $d['livreur_id']]))
            return 'Un livreur garde la même moto toute la journée (et inversement).';
        if (self::existe('SELECT 1 FROM panne_moto WHERE moto_id = ? AND date_debut <= ? AND date_fin >= ?',
                [$d['moto_id'], date('Y-m-d', $fin), $jour]))
            return 'Cette moto est en panne à cette date.';
        return null;
    }

    private static function existe(string $sql, array $valeurs): bool
    {
        $st = Flight::db()->prepare($sql);
        $st->execute($valeurs);
        return (bool) $st->fetchColumn();
    }

    public static function insert(array $data): void
    {
        $sql = 'INSERT INTO tournee (moto_id, livreur_id, trajet_id, date_debut, date_fin, montant_recette, montant_carburant)
                VALUES (:moto_id, :livreur_id, :trajet_id, :date_debut, :date_fin, :montant_recette, :montant_carburant)';
        $st = Flight::db()->prepare($sql);
        $st->execute($data);
    }

    public static function listeParJour(): array
    {
        $sql = "SELECT
                    DATE(t.date_debut) AS jour,
                    m.immatriculation,
                    CONCAT(l.nom, ' ', l.prenom) AS livreur,
                    SUM(tr.distance_km) AS km_effectues,
                    SUM(t.montant_recette) AS montant_recette,
                    SUM(t.montant_carburant) AS montant_carburant
                FROM tournee t
                JOIN moto m ON m.id = t.moto_id
                JOIN livreur l ON l.id = t.livreur_id
                JOIN trajet tr ON tr.id = t.trajet_id
                GROUP BY DATE(t.date_debut), m.id, l.id
                ORDER BY jour DESC, m.immatriculation";
        return Flight::db()->query($sql)->fetchAll();
    }

    public static function beneficeParMoto(): array
    {
        $sql = "SELECT
                    m.id,
                    m.immatriculation,
                    m.modele,
                    COALESCE(SUM(t.montant_recette - t.montant_carburant), 0) AS benefice_total
                FROM moto m
                LEFT JOIN tournee t ON t.moto_id = m.id
                GROUP BY m.id, m.immatriculation, m.modele
                ORDER BY benefice_total DESC";
        return Flight::db()->query($sql)->fetchAll();
    }

    public static function beneficeParJour(): array
    {
        $sql = "SELECT
                    DATE(t.date_debut) AS jour,
                    SUM(t.montant_recette) AS total_recette,
                    SUM(t.montant_carburant) AS total_carburant,
                    SUM(t.montant_recette - t.montant_carburant) AS benefice_journalier
                FROM tournee t
                GROUP BY DATE(t.date_debut)
                ORDER BY jour DESC";
        return Flight::db()->query($sql)->fetchAll();
    }

    public static function tourneesPlusRentablesParJour(): array
    {
        $sql = "WITH tournee_avec_benefice AS (
                    SELECT
                        t.id AS tournee_id,
                        DATE(t.date_debut) AS jour,
                        m.immatriculation,
                        CONCAT(l.nom, ' ', l.prenom) AS livreur,
                        d.nom AS depot,
                        z.nom AS zone,
                        (t.montant_recette - t.montant_carburant) AS benefice,
                        RANK() OVER (
                            PARTITION BY DATE(t.date_debut)
                            ORDER BY (t.montant_recette - t.montant_carburant) DESC
                        ) AS rang_jour
                    FROM tournee t
                    JOIN moto m ON m.id = t.moto_id
                    JOIN livreur l ON l.id = t.livreur_id
                    JOIN trajet tr ON tr.id = t.trajet_id
                    JOIN depot d ON d.id = tr.depot_id
                    JOIN zone_livraison z ON z.id = tr.zone_id
                )
                SELECT jour, tournee_id, immatriculation, livreur, depot, zone, benefice
                FROM tournee_avec_benefice
                WHERE rang_jour = 1
                ORDER BY jour DESC";
        return Flight::db()->query($sql)->fetchAll();
    }
}
