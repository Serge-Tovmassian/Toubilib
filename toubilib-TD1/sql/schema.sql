CREATE SEQUENCE specialite_id_seq START WITH 1;

CREATE TABLE patient (
    id varchar(64) PRIMARY KEY,
    nom varchar(64) NOT NULL,
    prenom varchar(64) NOT NULL,
    date_naissance date,
    adresse text,
    code_postal varchar(8),
    ville varchar(64),
    email varchar(128),
    telephone varchar(24) NOT NULL
);

CREATE TABLE specialite (
    id integer PRIMARY KEY DEFAULT nextval('specialite_id_seq'),
    libelle varchar(48) NOT NULL,
    description text
);

CREATE TABLE praticien (
    id varchar(64) PRIMARY KEY,
    nom varchar(48) NOT NULL,
    prenom varchar(48) NOT NULL,
    ville varchar(48) NOT NULL,
    email varchar(128) NOT NULL,
    telephone varchar(24) NOT NULL,
    specialite_id integer NOT NULL,
    structure_id uuid,
    rpps_id varchar(12),
    organisation bit(1) NOT NULL DEFAULT '0',
    nouveau_patient bit(1) NOT NULL DEFAULT '1',
    titre varchar(8) NOT NULL DEFAULT 'Dr.'
);

CREATE TABLE rdv (
    id varchar(64) PRIMARY KEY,
    praticien_id varchar(64) NOT NULL,
    patient_id varchar(64),
    date_heure_debut timestamp NOT NULL,
    status smallint NOT NULL DEFAULT 0,
    duree smallint NOT NULL DEFAULT 30,
    date_heure_fin timestamp,
    date_creation timestamp,
    motif_visite varchar(128)
);

SELECT setval('specialite_id_seq', 5, true);
