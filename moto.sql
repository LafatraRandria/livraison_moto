CREATE DATABASE Moto;
USE Moto;

CREATE TABLE moto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(30) NOT NULL UNIQUE,
    modele VARCHAR(100) NOT NULL,
    versement_minimum DECIMAL(12, 2) NOT NULL DEFAULT 0.00 CHECK (versement_minimum >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE livreur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(30) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE depot (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    adresse VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE zone_livraison (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE trajet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    distance_km DECIMAL(8, 2) NOT NULL CHECK (distance_km > 0),
    UNIQUE (depot_id, zone_id),
    CONSTRAINT fk_trajet_depot FOREIGN KEY (depot_id) REFERENCES depot(id),
    CONSTRAINT fk_trajet_zone FOREIGN KEY (zone_id) REFERENCES zone_livraison(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tournee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    livreur_id INT NOT NULL,
    trajet_id INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    montant_recette DECIMAL(12, 2) NOT NULL DEFAULT 0.00 CHECK (montant_recette >= 0),
    montant_carburant DECIMAL(12, 2) NOT NULL DEFAULT 0.00 CHECK (montant_carburant >= 0),
    CHECK (date_fin >= date_debut),
    CONSTRAINT fk_tournee_moto FOREIGN KEY (moto_id) REFERENCES moto(id),
    CONSTRAINT fk_tournee_livreur FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    CONSTRAINT fk_tournee_trajet FOREIGN KEY (trajet_id) REFERENCES trajet(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE panne_moto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif VARCHAR(255) NULL,
    CHECK (date_fin >= date_debut),
    CONSTRAINT fk_panne_moto FOREIGN KEY (moto_id) REFERENCES moto(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE regle_salaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    taux_haut DECIMAL(5, 4) NOT NULL CHECK (taux_haut >= 0 AND taux_haut <= 1),
    taux_bas DECIMAL(5, 4) NOT NULL CHECK (taux_bas >= 0 AND taux_bas <= 1),
    date_effet DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE salaire_journalier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_jour DATE NOT NULL,
    livreur_id INT NOT NULL,
    moto_id INT NOT NULL,
    versement_total DECIMAL(12, 2) NOT NULL,
    versement_minimum_applique DECIMAL(12, 2) NOT NULL,
    taux_applique DECIMAL(5, 4) NOT NULL,
    montant_salaire DECIMAL(12, 2) NOT NULL,
    UNIQUE (date_jour, livreur_id, moto_id),
    CONSTRAINT fk_salaire_livreur FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    CONSTRAINT fk_salaire_moto FOREIGN KEY (moto_id) REFERENCES moto(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO moto (immatriculation, modele, versement_minimum) VALUES
('1234 TBA', 'Yamaha YBR 125', 40000),
('5678 TBD', 'Honda CB125F', 45000),
('9012 TBE', 'TVS Apache RTR', 35000);

INSERT INTO livreur (nom, prenom, telephone) VALUES
('Rakoto', 'Andry', '0341122334'),
('Rabe', 'Mialy', '0332233445'),
('Randria', 'Tiana', '0323344556');

INSERT INTO depot (nom, adresse) VALUES
('Depot Centre', 'Soarano, Antananarivo'),
('Depot Sud', 'Ankadimbahoaka, Antananarivo');

INSERT INTO zone_livraison (nom) VALUES
('Analakely'),
('Ivandry'),
('Andoharanofotsy');

INSERT INTO trajet (depot_id, zone_id, distance_km) VALUES
(1, 1, 6.0),
(1, 2, 14.0),
(2, 3, 10.0),
(2, 1, 12.0);

INSERT INTO regle_salaire (taux_haut, taux_bas, date_effet) VALUES
(0.25, 0.08, '2026-12-01');

INSERT INTO tournee (moto_id, livreur_id, trajet_id, date_debut, date_fin, montant_recette, montant_carburant) VALUES
(1, 1, 1, '2026-12-10 08:30:00', '2026-12-10 09:15:00', 25000, 5000),
(1, 1, 2, '2026-12-10 10:00:00', '2026-12-10 11:20:00', 30000, 9000),
(2, 2, 3, '2026-12-10 09:00:00', '2026-12-10 10:10:00', 20000, 7000),
(2, 1, 2, '2026-12-11 08:45:00', '2026-12-11 10:00:00', 35000, 9500),
(3, 3, 4, '2026-12-11 11:00:00', '2026-12-11 12:15:00', 42000, 8000);

INSERT INTO panne_moto (moto_id, date_debut, date_fin, motif) VALUES
(3, '2026-12-03', '2026-12-05', 'Crevaison et kit chaine'),
(1, '2026-12-12', '2026-12-12', 'Revision generale');