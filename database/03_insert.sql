/* ==================================================================
   GÉNÉRATEUR DE DONNÉES  (50 FAMILLES + COMPTE)
   ================================================================== */

-- 1. NETTOYAGE (On repart de zéro)
TRUNCATE TABLE invitation, fichier, dossier_fichier, dossier, alerte, suivi_aide, fichierAide, aide, depense, projet, budget, cookie, membre_famille, famille, utilisateur RESTART IDENTITY CASCADE;


-- 2. GÉNÉRATION INTELLIGENTE (PL/pgSQL)
-- Ce bloc crée 50 familles avec des vrais noms tirés au sort
DO $$
DECLARE
    -- Banques de données
    tab_noms text[] := ARRAY['Martin', 'Bernard', 'Thomas', 'Petit', 'Robert', 'Richard', 'Durand', 'Dubois', 'Moreau', 'Laurent', 'Simon', 'Michel', 'Lefebvre', 'Leroy', 'Roux', 'David', 'Bertrand', 'Morel', 'Fournier', 'Girard', 'Bonnet', 'Dupont', 'Lambert', 'Fontaine', 'Rousseau', 'Vincent', 'Muller', 'Lefevre', 'Faure', 'Andre', 'Mercier', 'Blanc', 'Guerin', 'Boyer', 'Garnier', 'Chevalier', 'Francois', 'Legrand', 'Gauthier', 'Garcia'];
    tab_prenoms text[] := ARRAY['Jean', 'Marie', 'Pierre', 'Sophie', 'Thomas', 'Claire', 'Luc', 'Julie', 'Marc', 'Alice', 'Nicolas', 'Emma', 'Paul', 'Léa', 'David', 'Chloé', 'Julien', 'Camille', 'Antoine', 'Manon', 'Lucas', 'Inès', 'Hugo', 'Sarah', 'Louis', 'Eva', 'Mathieu', 'Lola', 'Alexandre', 'Anaïs'];
    
    -- Variables
    i INT; j INT;
    fam_id INT; bud_id INT; u_id INT;
    nb_membres INT;
    
    nom_fam text;
    nom_u text; prenom_u text; email_u text; role_u text;
BEGIN
    -- On boucle 50 fois pour créer 50 familles
    FOR i IN 1..50 LOOP
        
        -- 1. Création Famille (Nom aléatoire)
        nom_fam := 'Famille ' || tab_noms[floor(random() * array_length(tab_noms, 1) + 1)];
        INSERT INTO famille (nom, code_invitation) 
        VALUES (nom_fam, 100000 + i) RETURNING famille_id INTO fam_id;
        
        -- 2. Création Budget
        INSERT INTO budget (famille_id, montant) 
        VALUES (fam_id, (random() * 6000 + 1500)::numeric(10,2)) RETURNING budget_id INTO bud_id;
        
        -- 3. Création des Membres (1 à 3 personnes par famille)
        nb_membres := floor(random() * 3 + 1)::int;
        
        FOR j IN 1..nb_membres LOOP
            -- Pioche nom/prénom aléatoire
            nom_u := tab_noms[floor(random() * array_length(tab_noms, 1) + 1)];
            prenom_u := tab_prenoms[floor(random() * array_length(tab_prenoms, 1) + 1)];
            
            -- Génération email unique (prenom.nom.familleID.membreID@test.com)
            -- On nettoie les accents pour l'email
            email_u := lower(translate(prenom_u, 'éèàëïöüç', 'eeaeiouc')) || '.' || lower(translate(nom_u, 'éèàëïöüç', 'eeaeiouc')) || '.' || fam_id || j || '@test.com';
            
            INSERT INTO utilisateur (nom, prenom, email, mdp, datenaissance, est_actif)
            VALUES (nom_u, prenom_u, email_u, '$2y$12$Pdb.yh.gOeG6Xp5fl1G6xuxDxK6B9OcvSLcVbWrhu.nZyOEp0caJ6', '1985-06-15', TRUE)
            RETURNING utilisateur_id INTO u_id;
            
            -- Le premier est ADMIN, les autres AIDANT
            role_u := CASE WHEN j=1 THEN 'ADMIN' ELSE 'AIDANT' END;
            
            INSERT INTO membre_famille (utilisateur_id, famille_id, role, droits)
            VALUES (u_id, fam_id, role_u, TRUE);
            
            INSERT INTO cookie (utilisateur_id, read_cgu, necessary, functional, performance, ads)
            VALUES (u_id, TRUE, TRUE, TRUE, FALSE, FALSE);
            
            -- 4. Dépenses aléatoires pour chaque membre
            INSERT INTO depense (budget_id, utilisateur_id, categorie, nom, montant, date_dep)
            SELECT bud_id, u_id, 
                   (ARRAY['COURSES', 'LOYER', 'MEDICAMENTS', 'AIDE', 'DIVERS'])[floor(random()*5+1)],
                   'Dépense ' || (ARRAY['Supermarché', 'Pharmacie', 'Loyer', 'Facture', 'Courses'])[floor(random()*5+1)],
                   (random()*150 + 20)::numeric(10,2),
                   CURRENT_DATE - (random()*365)::int * INTERVAL '1 day'
            FROM generate_series(1, floor(random()*4+1)::int);
            
        END LOOP;
        
        -- 5. Une Aide aléatoire par famille
        INSERT INTO aide (budget_id, nom, description, lien, document_requis, montant)
        VALUES (bud_id, (ARRAY['APA', 'APL', 'ASH', 'AJPA'])[floor(random()*4+1)], 'Aide générée', 'https://service-public.fr', 'CNI, RIB', 500.00);
        
        -- Suivi
        INSERT INTO suivi_aide (aide_id, famille_id, statut, fichier_ajoute)
        VALUES (currval('aide_aide_id_seq'), fam_id, (ARRAY['A_DEMANDER', 'EN_ATTENTE', 'RECU'])[floor(random()*3+1)], FALSE);
        
    END LOOP;
END $$;


/* ==================================================================
   3. TON UTILISATEUR SPÉCIFIQUE (Pour te connecter)
   ================================================================== */

-- Famille et Budget
INSERT INTO famille (famille_id, nom, code_invitation) VALUES (1000, 'Famille Garnier', 999999);
INSERT INTO budget (budget_id, famille_id, montant) VALUES (1000, 1000, 5000.00);

-- Utilisateur
INSERT INTO utilisateur (utilisateur_id, nom, prenom, email, mdp, datenaissance, est_actif) 
VALUES (1000, 'Garnier', 'Théo', 'admin@test.com', '$2y$12$Pdb.yh.gOeG6Xp5fl1G6xuxDxK6B9OcvSLcVbWrhu.nZyOEp0caJ6', '1990-05-15', TRUE);

-- Membre
INSERT INTO membre_famille (utilisateur_id, famille_id, role, droits) 
VALUES (1000, 1000, 'ADMIN', TRUE);

-- Cookies
INSERT INTO cookie (utilisateur_id, read_cgu, necessary, functional, performance, ads) 
VALUES (1000, TRUE, TRUE, TRUE, FALSE, FALSE);

-- Dépenses
INSERT INTO depense (budget_id, utilisateur_id, categorie, nom, montant, date_dep) VALUES 
(1000, 1000, 'COURSES', 'Supermarché', 124.50, CURRENT_DATE),
(1000, 1000, 'LOYER', 'Loyer Janvier', 750.00, CURRENT_DATE - INTERVAL '10 days'),
(1000, 1000, 'MEDICAMENTS', 'Pharmacie', 45.20, CURRENT_DATE - INTERVAL '5 days');

-- Aide
INSERT INTO aide (aide_id, budget_id, nom, description, lien, document_requis, montant) 
VALUES (1000, 1000, 'APA', 'Allocation Personnalisée', 'https://service-public.fr', 'CNI, RIB', 450.00);

-- Suivi
INSERT INTO suivi_aide (aide_id, famille_id, statut, fichier_ajoute) 
VALUES (1000, 1000, 'EN_ATTENTE', FALSE);