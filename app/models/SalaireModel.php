<?php

namespace App\Models;

use Flight;

class SalaireModel
{
    public static function salairesJournaliers(): array
    {
        $sql = "SELECT v.jour, CONCAT(l.nom,' ',l.prenom) AS livreur, m.immatriculation, v.versement, mi.montant AS minimum,
       IF(v.versement >= mi.montant, r.taux_haut, r.taux_bas) AS taux,
       ROUND(v.versement * IF(v.versement >= mi.montant, r.taux_haut, r.taux_bas), 2) AS salaire
FROM (SELECT DATE(date_debut) AS jour, moto_id, livreur_id, SUM(montant_recette) AS versement
      FROM tournee GROUP BY DATE(date_debut), moto_id, livreur_id) v
JOIN livreur l ON l.id = v.livreur_id
JOIN moto m ON m.id = v.moto_id
JOIN versement_minimum mi ON mi.moto_id = v.moto_id AND mi.date_effet =
     (SELECT MAX(date_effet) FROM versement_minimum WHERE moto_id = v.moto_id AND date_effet <= v.jour)
JOIN regle_salaire r ON r.date_effet =
     (SELECT MAX(date_effet) FROM regle_salaire WHERE date_effet <= v.jour)
ORDER BY v.jour DESC, livreur";
        return Flight::db()->query($sql)->fetchAll();
    }

    public static function allRegles(): array
    {
        return Flight::db()->query('SELECT * FROM regle_salaire ORDER BY date_effet DESC')->fetchAll();
    }

    public static function addRegle(float $haut, float $bas, string $date): void
    {
        $st = Flight::db()->prepare('INSERT INTO regle_salaire (taux_haut, taux_bas, date_effet) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE taux_haut = VALUES(taux_haut), taux_bas = VALUES(taux_bas)');
        $st->execute([$haut, $bas, $date]);
    }
}
