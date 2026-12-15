USE livraison_moto;

-- 1. Liste par jour des motos et du livreur (1.a km, 1.b recette, 1.c carburant)
SELECT DATE(t.date_debut) AS jour, 
        m.immatriculation, 
        CONCAT(l.nom,' ',l.prenom) AS livreur,
        SUM(tr.distance_km) AS km_effectues, SUM(t.montant_recette) AS montant_recette,
        SUM(t.montant_carburant) AS montant_carburant
FROM tournee t
JOIN moto m ON m.id = t.moto_id
JOIN livreur l ON l.id = t.livreur_id
JOIN trajet tr ON tr.id = t.trajet_id
GROUP BY DATE(t.date_debut), m.id, l.id
ORDER BY jour DESC, m.immatriculation;

-- 2. Total bénéfice par moto
SELECT m.immatriculation, 
        COALESCE(SUM(t.montant_recette - t.montant_carburant),0) AS benefice
FROM moto m LEFT JOIN tournee t ON t.moto_id = m.id
GROUP BY m.id ORDER BY benefice DESC;

-- 3. Total bénéfice par jour
SELECT DATE(date_debut) AS jour, 
    SUM(montant_recette - montant_carburant) AS benefice
FROM tournee GROUP BY DATE(date_debut) ORDER BY jour DESC;

-- 4. Tournées les plus rentables par jour
SELECT jour, id, benefice FROM (
    SELECT id, DATE(date_debut) AS jour, montant_recette - montant_carburant AS benefice,
           RANK() OVER (PARTITION BY DATE(date_debut) ORDER BY montant_recette - montant_carburant DESC) AS rang
    FROM tournee
) x WHERE rang = 1 ORDER BY jour DESC;

-- Pannes 1. Motos disponibles à une date
SET @d = '2026-11-02';
SELECT * FROM moto m WHERE NOT EXISTS (
    SELECT 1 FROM panne_moto p WHERE p.moto_id = m.id AND @d BETWEEN p.date_debut AND p.date_fin);

-- Pannes 2. Taux de pannes du mois (base 25 jours)
SET @debut = '2026-11-01';
SELECT m.immatriculation,
       COALESCE(SUM(DATEDIFF(LEAST(p.date_fin, LAST_DAY(@debut)), GREATEST(p.date_debut, @debut)) + 1),0) AS jours,
       LEAST(100, ROUND(COALESCE(SUM(DATEDIFF(LEAST(p.date_fin, LAST_DAY(@debut)), GREATEST(p.date_debut, @debut)) + 1),0) * 100 / 25, 2)) AS taux
FROM moto m
LEFT JOIN panne_moto p ON p.moto_id = m.id AND p.date_debut <= LAST_DAY(@debut) AND p.date_fin >= @debut
GROUP BY m.id;

-- Salaire journalier : taux et minimum en vigueur ce jour-là
SELECT v.jour, CONCAT(l.nom,' ',l.prenom) AS livreur, m.immatriculation, v.versement, mi.montant AS minimum,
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
ORDER BY v.jour DESC, livreur;
