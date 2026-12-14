DROP DATABASE IF EXISTS livraison_moto;
CREATE DATABASE livraison_moto CHARACTER SET utf8mb4;
USE livraison_moto;

CREATE TABLE moto (id INT AUTO_INCREMENT PRIMARY KEY, immatriculation VARCHAR(20) NOT NULL UNIQUE, modele VARCHAR(50) NOT NULL);
CREATE TABLE livreur (id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(50) NOT NULL, prenom VARCHAR(50) NOT NULL, telephone VARCHAR(20));
CREATE TABLE depot (id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(50) NOT NULL UNIQUE, adresse VARCHAR(100));
CREATE TABLE zone_livraison (id INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(50) NOT NULL UNIQUE);

CREATE TABLE trajet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    distance_km DECIMAL(6,2) NOT NULL CHECK (distance_km > 0),
    UNIQUE (depot_id, zone_id),
    FOREIGN KEY (depot_id) REFERENCES depot(id),
    FOREIGN KEY (zone_id) REFERENCES zone_livraison(id)
);

CREATE TABLE tournee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    livreur_id INT NOT NULL,
    trajet_id INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    montant_recette DECIMAL(12,2) NOT NULL CHECK (montant_recette >= 0),
    montant_carburant DECIMAL(12,2) NOT NULL CHECK (montant_carburant >= 0),
    CHECK (date_fin > date_debut),
    FOREIGN KEY (moto_id) REFERENCES moto(id),
    FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    FOREIGN KEY (trajet_id) REFERENCES trajet(id)
);

CREATE TABLE panne_moto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif VARCHAR(100),
    CHECK (date_fin >= date_debut),
    FOREIGN KEY (moto_id) REFERENCES moto(id)
);

CREATE TABLE versement_minimum (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    montant DECIMAL(12,2) NOT NULL CHECK (montant >= 0),
    date_effet DATE NOT NULL,
    UNIQUE (moto_id, date_effet),
    FOREIGN KEY (moto_id) REFERENCES moto(id)
);

CREATE TABLE regle_salaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    taux_haut DECIMAL(5,4) NOT NULL,
    taux_bas DECIMAL(5,4) NOT NULL,
    date_effet DATE NOT NULL UNIQUE
);
