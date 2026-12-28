CREATE DATABASE IF NOT EXISTS chapeaudent_eval
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE chapeaudent_eval;

-- Table cabinet
CREATE TABLE IF NOT EXISTS cabinet (
    id VARCHAR(30) PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    ville VARCHAR(80) NOT NULL,
    adresse VARCHAR(255) not null,
    pmr BOOLEAN NOT NULL
);

-- Table créneau
CREATE TABLE IF NOT EXISTS creneau (
    id VARCHAR(30) PRIMARY KEY,
    cabinet_id VARCHAR(30) NOT NULL,
    debut DATETIME NOT NULL,
    duree_minutes INT NOT NULL,
    motif VARCHAR(30) NOT NULL,
    disponible BOOLEAN NOT NULL,
    
    CONSTRAINT fk_creneau_cabinet
    FOREIGN KEY (cabinet_id) REFERENCES cabinet(id),

    CONSTRAINT chk_creneau_duree
    CHECK (duree_minutes > 0),

    CONSTRAINT chk_creneau_motif
    CHECK (motif IN ('bilan', 'detartrage', 'consultation')),

    INDEX idx_creneau_disponible_debut (disponible, debut, id),
    INDEX idx_creneau_cabinet (cabinet_id)
);

-- Table demande 
CREATE TABLE IF NOT EXISTS demande (
id INT AUTO_INCREMENT PRIMARY KEY,
creneau_id VARCHAR(30) NOT NULL UNIQUE,
nom_test VARCHAR(100) NOT NULL,
prenom_test VARCHAR(100) NOT NULL,
email_test VARCHAR(254) NOT NULL,
rappels BOOLEAN NOT NULL,
statut VARCHAR(20) NOT NULL,
cree_le DATETIME NOT NULL,

CONSTRAINT fk_demande_creneau
FOREIGN KEY (creneau_id) REFERENCES creneau(id),

CONSTRAINT chk_demande_statut
CHECK (statut IN ('en_attente', 'confirme', 'annule')),

INDEX idx_demande_statut_cree (statut, cree_le, id)
);