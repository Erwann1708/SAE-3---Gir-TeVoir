/* --- 1. UTILISATEURS & FAMILLES --- */

CREATE TABLE utilisateur (
    utilisateur_id SERIAL UNIQUE NOT NULL PRIMARY KEY,
    mdp VARCHAR(100),
    nom VARCHAR(50),
    prenom VARCHAR(50),
    email VARCHAR(255) NOT NULL UNIQUE,
    datenaissance DATE
);

create table famille(
famille_id SERIAL UNIQUE NOT NULL primary key,
nom VARCHAR
/*code_invitation INTEGER NOT NULL*/
);

create table budget(
    budget_id SERIAL PRIMARY KEY,
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id),
    montant NUMERIC(10,2)
);

create table aide(
    aide_id SERIAL PRIMARY KEY,
    budget_id INTEGER NOT NULL REFERENCES budget(budget_id), 
    nom VARCHAR(100),
    description TEXT,
    lien VARCHAR(255),
    document_requis VARCHAR(255),
    date_fin_validite DATE,
    montant NUMERIC(10,2)
);

create table depense(
    depense_id SERIAL PRIMARY KEY,
    budget_id INTEGER NOT NULL REFERENCES budget(budget_id), 
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(utilisateur_id),
    categorie VARCHAR(50) CHECK (categorie IN ('COURSES', 'LOYER', 'MEDICAMENTS', 'MATERIEL_MEDICAL', 'DIVERS', 'AIDE')),
    nom VARCHAR(100),
    montant NUMERIC(10,2),
    date_dep DATE
);

create table dossier(
    dossier_id SERIAL PRIMARY KEY,
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id), 
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(utilisateur_id), 
    nom VARCHAR(100)
);

create table fichier(
    fichier_id SERIAL PRIMARY KEY,
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id), 
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(utilisateur_id),
    nom VARCHAR(100),
    date_creation DATE,
    contenu TEXT
);


create table documents_aides(
    aide_id INTEGER NOT NULL REFERENCES aide(aide_id),
    fichier_id INTEGER NOT NULL REFERENCES fichier(fichier_id),
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id),
    PRIMARY KEY (aide_id, fichier_id)
);

create table Alerte(
    alerte_id SERIAL PRIMARY KEY,
    famille_id INTEGER REFERENCES famille (famille_id), 
    aide_id INTEGER REFERENCES aide (aide_id), 
    fichier_id INTEGER REFERENCES fichier (fichier_id),
    date_expiration DATE NOT NULL,
    date_rappel DATE
);

create table Dossier_fichier(
    dossier_id INTEGER REFERENCES dossier (dossier_id),
    fichier_id INTEGER REFERENCES fichier (fichier_id),
    PRIMARY KEY (dossier_id, fichier_id)
);

create table suivi_aide(
    aide_id INTEGER NOT NULL REFERENCES aide(aide_id),
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id),
alerte_id INTEGER REFERENCES alerte(alerte_id),
    fichier_ajoute BOOLEAN NOT NULL DEFAULT FALSE,
    statut TEXT NOT NULL CHECK (statut IN ('EN_COURS', 'TERMINE', 'ANNULE')),
    PRIMARY KEY (aide_id, famille_id)
);

CREATE TABLE membre_famille (
    utilisateur_id INTEGER NOT NULL,
    famille_id INTEGER NOT NULL,
    role TEXT NOT NULL CHECK (role IN ('ADMIN', 'AIDE', 'AIDANT', 'AUTRE')),
    droits BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (utilisateur_id, famille_id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(utilisateur_id),
    FOREIGN KEY (famille_id) REFERENCES famille(famille_id)
);

CREATE TABLE projet (
    projet_id SERIAL PRIMARY KEY,
    budget_id INTEGER NOT NULL REFERENCES budget(budget_id) ON DELETE CASCADE,
    nom VARCHAR(100) NOT NULL,
    montant_cible NUMERIC(10,2) NOT NULL,
    montant_actuel NUMERIC(10,2) DEFAULT 0
);

CREATE TABLE cookie (
    utilisateur_id INTEGER PRIMARY KEY REFERENCES utilisateur(utilisateur_id) ON DELETE CASCADE,
    read_cgu BOOLEAN NOT NULL,
    necessary BOOLEAN NOT NULL,
    functional BOOLEAN DEFAULT FALSE,
    performance BOOLEAN DEFAULT FALSE,
    ads BOOLEAN DEFAULT FALSE
);


/* --- 2. GESTION FINANCIÈRE --- */

CREATE TABLE budget (
    budget_id SERIAL PRIMARY KEY,
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id),
    montant NUMERIC(10,2)
);

CREATE TABLE projet (
    projet_id SERIAL PRIMARY KEY,
    budget_id INTEGER NOT NULL REFERENCES budget(budget_id) ON DELETE CASCADE,
    nom VARCHAR(100) NOT NULL,
    montant_cible NUMERIC(10,2) NOT NULL,
    montant_actuel NUMERIC(10,2) DEFAULT 0
);

CREATE TABLE depense (
    depense_id SERIAL PRIMARY KEY,
    budget_id INTEGER NOT NULL REFERENCES budget(budget_id), 
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(utilisateur_id),
    categorie VARCHAR(50) CHECK (categorie IN ('COURSES', 'LOYER', 'MEDICAMENTS', 'MATERIEL_MEDICAL', 'DIVERS', 'AIDE')),
    nom VARCHAR(100),
    montant NUMERIC(10,2),
    date_dep DATE
);


/* --- 3. GESTION DES AIDES & DOCUMENTS --- */

CREATE TABLE aide (
    aide_id SERIAL PRIMARY KEY,
    budget_id INTEGER NOT NULL REFERENCES budget(budget_id), 
    nom VARCHAR(100),
    description TEXT,
    lien VARCHAR(255),
    document_requis VARCHAR(255),
    date_fin_validite DATE,
    montant NUMERIC(10,2)
);

/* Mise à jour pour le système de fichiers sécurisé */
CREATE TABLE fichier (
    fichier_id SERIAL PRIMARY KEY,
    aide_id INTEGER NOT NULL REFERENCES aide(aide_id) ON DELETE CASCADE,
    nom_origine VARCHAR(255) NOT NULL,   -- Ex: facture.pdf
    nom_stocke VARCHAR(255) NOT NULL,    -- Ex: 12/65a4b...pdf (Chemin sécurisé)
    date_creation DATE DEFAULT CURRENT_DATE
);

CREATE TABLE alerte (
    alerte_id SERIAL PRIMARY KEY,
    famille_id INTEGER REFERENCES famille (famille_id), 
    aide_id INTEGER REFERENCES aide (aide_id), 
    fichier_id INTEGER REFERENCES fichier (fichier_id),
    date_expiration DATE NOT NULL,
    date_rappel DATE
);

CREATE TABLE suivi_aide (
    aide_id INTEGER NOT NULL REFERENCES aide(aide_id),
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id),
    alerte_id INTEGER REFERENCES alerte(alerte_id),
    fichier_ajoute BOOLEAN NOT NULL DEFAULT FALSE,
    statut TEXT NOT NULL CHECK (statut IN ('EN_COURS', 'TERMINE', 'ANNULE')),
    PRIMARY KEY (aide_id, famille_id)
);


/* --- 4. DOSSIERS (ORGANISATION) --- */

CREATE TABLE dossier (
    dossier_id SERIAL PRIMARY KEY,
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id), 
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(utilisateur_id), 
    nom VARCHAR(100)
);

CREATE TABLE dossier_fichier (
    dossier_id INTEGER REFERENCES dossier (dossier_id),
    fichier_id INTEGER REFERENCES fichier (fichier_id),
    PRIMARY KEY (dossier_id, fichier_id)
);