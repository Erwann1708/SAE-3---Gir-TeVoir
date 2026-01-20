-- INSERTION DES BASES (Famille et Utilisateurs)
INSERT INTO utilisateur (nom, prenom, email, mdp, datenaissance, est_actif) VALUES 
('Dupont', 'Jean', 'jean.admin@mail.com', '$2y$10$xyz', '1975-05-12', TRUE),
('Dupont', 'Marie', 'marie.aidant@mail.com', '$2y$10$xyz', '1978-08-20', TRUE),
('Lemoine', 'Sophie', 'sophie.pro@mail.com', '$2y$10$xyz', '1990-11-05', TRUE);

INSERT INTO famille (nom, code_invitation) VALUES ('Famille Dupont', 452189);

INSERT INTO membre_famille (utilisateur_id, famille_id, role) VALUES 
(1, 1, 'ADMIN'), (2, 1, 'AIDANT'), (3, 1, 'AUTRE');

INSERT INTO budget (famille_id, montant) VALUES (1, 5000.00);

-- GÉNÉRATION DE 1000 DÉPENSES ALÉATOIRES (PostgreSQL)
-- Si vous n'êtes pas sur PostgreSQL, je peux vous fournir un fichier texte brut.
INSERT INTO depense (budget_id, utilisateur_id, categorie, nom, montant, date_dep)
SELECT 
    1, -- budget_id
    (ARRAY[1, 2, 3])[floor(random() * 3 + 1)], -- utilisateur_id aléatoire (Jean, Marie ou Sophie)
    (ARRAY['COURSES', 'LOYER', 'MEDICAMENTS', 'MATERIEL_MEDICAL', 'DIVERS', 'AIDE'])[floor(random() * 6 + 1)], -- categorie
    'Dépense automatique n°' || i, -- nom
    (random() * (200 - 5) + 5)::NUMERIC(10,2), -- montant entre 5 et 200€
    '2025-01-01'::date + (random() * 380)::integer -- date sur les 380 derniers jours
FROM generate_series(1, 1000) s(i);

-- AJOUT DE QUELQUES DOSSIERS POUR LE TEST
INSERT INTO dossier (famille_id, utilisateur_id, nom)
SELECT 1, 1, 'Archive Mois ' || i FROM generate_series(1, 12) s(i);