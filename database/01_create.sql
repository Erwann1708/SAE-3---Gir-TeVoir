create table utilisateur(
utilisateur_id SERIAL UNIQUE NOT NULL primary key,
mdp VARCHAR(100),
nom varchar(50),
prenom varchar(50),
email VARCHAR(255) NOT NULL UNIQUE,
datenaissance date,
code_verification VARCHAR(6),
est_actif BOOLEAN DEFAULT FALSE
);

CREATE TABLE famille (
    famille_id SERIAL UNIQUE NOT NULL PRIMARY KEY,
    nom VARCHAR(255),
    code_invitation INTEGER NOT NULL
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

CREATE TABLE fichierAide (
    fichier_id SERIAL PRIMARY KEY,
    aide_id INTEGER NOT NULL REFERENCES aide(aide_id) ON DELETE CASCADE,
    nom_origine VARCHAR(255) NOT NULL,
    nom_stocke VARCHAR(255) NOT NULL,
    date_creation DATE DEFAULT CURRENT_DATE
);

CREATE TABLE alerte (
    alerte_id SERIAL PRIMARY KEY,
    famille_id INTEGER REFERENCES famille (famille_id), 
    aide_id INTEGER REFERENCES aide (aide_id), 
    fichier_id INTEGER REFERENCES fichierAide (fichier_id), 
    date_expiration DATE NOT NULL,
    date_rappel DATE
);

CREATE TABLE suivi_aide (
    aide_id INTEGER NOT NULL REFERENCES aide(aide_id),
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id),
    alerte_id INTEGER REFERENCES alerte(alerte_id),
    fichier_ajoute BOOLEAN NOT NULL DEFAULT FALSE,
    statut TEXT NOT NULL CHECK (statut IN ('A_DEMANDER', 'EN_ATTENTE', 'DOC_MANQUANT', 'RECU', 'ARCHIVE')),
    PRIMARY KEY (aide_id, famille_id)
);


/* --- 4. DOSSIERS (ORGANISATION) --- */

create table dossier(
    dossier_id SERIAL PRIMARY KEY,
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id), 
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(utilisateur_id), 
    nom VARCHAR(100),
    parent_id INTEGER REFERENCES dossier(dossier_id) ON DELETE CASCADE -- Ajouté ici
);


CREATE TABLE dossier_fichier (
    dossier_id INTEGER REFERENCES dossier (dossier_id),
    fichier_id INTEGER REFERENCES fichierAide (fichier_id),
    PRIMARY KEY (dossier_id, fichier_id)
);


create table fichier(
    fichier_id SERIAL PRIMARY KEY,
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id), 
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(utilisateur_id),
    nom VARCHAR(100),
    date_creation DATE,
    contenu TEXT,
    dossier_id INTEGER REFERENCES dossier(dossier_id) ON DELETE CASCADE -- Ajouté ici
);



/* ---  DONNÉES DE TEST (INDISPENSABLE POUR ÉVITER LES ERREURS) --- */
/*
INSERT INTO utilisateur (nom, prenom, email, mdp, datenaissance) 
VALUES ('Testeur', 'Principal', 'test@app.fr', 'secret', '2000-01-01');

INSERT INTO famille (famille_id, nom, code_invitation) 
VALUES (1, 'Famille Test', 1234);

INSERT INTO membre_famille (utilisateur_id, famille_id, role) 
VALUES (1, 1, 'AIDANT');

INSERT INTO budget (budget_id, famille_id, montant) 
VALUES (1, 1, 0);*/

CREATE TABLE invitation (
    invitation_id SERIAL PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    famille_id INTEGER NOT NULL REFERENCES famille(famille_id) ON DELETE CASCADE,
    role_prevu VARCHAR(50) NOT NULL CHECK (role_prevu IN ('ADMIN', 'AIDE', 'AIDANT', 'AUTRE')),
    code VARCHAR(10) NOT NULL UNIQUE, -- Le code unique généré (ex: INV-4521)
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    est_utilise BOOLEAN DEFAULT FALSE
);
