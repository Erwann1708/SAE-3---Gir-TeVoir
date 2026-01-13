/* * Script d'initialisation des données
 * Ordre d'insertion respecté pour satisfaire les contraintes de clés étrangères.
 */

-- Nettoyage préalable (optionnel, pour éviter les erreurs de doublons si on relance le script)
TRUNCATE TABLE suivi_aide, Dossier_fichier, Alerte, depense, aide, fichier, dossier, membre_famille, budget, utilisateur, famille RESTART IDENTITY CASCADE;

-- 1. Insertion des Familles (Source: famille.txt)
INSERT INTO famille (famille_id) VALUES 
(1),
(2),
(3);

-- 2. Insertion des Utilisateurs (Source: utilisateur.txt)
INSERT INTO utilisateur (utilisateur_id, mdp, nom, prenom, datenaissance) VALUES 
(1, 'mdp123', 'Dupont', 'Jean', '2003-04-12'),
(2, 'mdp456', 'Dupont', 'Marie', '2005-06-20'),
(3, 'mdp789', 'Martin', 'Paul', '2000-01-15'),
(4, 'mdp111', 'Durand', 'Alice', '1998-09-03'),
(5, 'mdp222', 'Bernard', 'Lucas', '2002-11-22');

-- 3. Insertion des Budgets (Source: budget.txt)
INSERT INTO budget (budget_id, famille_id) VALUES 
(1, 1),
(2, 2),
(3, 3);

-- 4. Insertion des Membres de la Famille (Source: membre_famille.txt)
-- Note : Conversion de '1'/'0' en TRUE/FALSE pour la colonne 'droits'
INSERT INTO membre_famille (utilisateur_id, famille_id, role, droits) VALUES 
(1, 1, 'ADMIN', TRUE),
(2, 1, 'AIDANT', TRUE),
(3, 2, 'ADMIN', TRUE),
(4, 3, 'ADMIN', TRUE),
(5, 3, 'AIDE', TRUE);

-- 5. Insertion des Dossiers (Source: dossier.txt)
INSERT INTO dossier (dossier_id, famille_id, utilisateur_id, nom) VALUES 
(1, 1, 1, 'Dossier CAF'),
(2, 2, 3, 'Dossier Aide Sociale'),
(3, 3, 4, 'Dossier Département');

-- 6. Insertion des Fichiers (Source: fichier.txt)
INSERT INTO fichier (fichier_id, famille_id, utilisateur_id, nom, date_creation, contenu) VALUES 
(1, 1, 1, 'avis_imposition.pdf', '2025-03-01', 'PDF avis imposition'),
(2, 1, 2, 'contrat_location.pdf', '2025-03-05', 'PDF contrat'),
(3, 2, 3, 'justificatif_domicile.pdf', '2025-03-10', 'PDF justificatif'),
(4, 3, 4, 'facture_electricite.pdf', '2025-03-15', 'PDF facture');

-- 7. Insertion des Aides (Source: aide.txt)
INSERT INTO aide (aide_id, budget_id, nom, description, document_requis, date_fin_validite, montant) VALUES 
(1, 1, 'Aide CAF', 'Aide financière CAF', 'Avis imposition', '2026-12-31', 250.00),
(2, 1, 'Aide logement', 'APL logement', 'Contrat location', '2025-10-01', 180.00),
(3, 2, 'Aide départementale', 'Aide sociale locale', 'Justificatif domicile', '2025-09-30', 120.00);

-- 8. Insertion des Dépenses (Source: depense.txt)
INSERT INTO depense (depense_id, budget_id, utilisateur_id, categorie, nom, montant, date_dep) VALUES 
(1, 1, 1, 'Logement', 'Loyer avril', 650.00, '2025-04-01'),
(2, 1, 2, 'Santé', 'Médecin', 25.00, '2025-04-10'),
(3, 2, 3, 'Loisirs', 'Cinéma', 15.00, '2025-04-15'),
(4, 3, 4, 'Transports et véhicules', 'Essence', 70.00, '2025-04-18'),
(5, 3, 5, 'Vie quotidienne', 'Courses', 95.50, '2025-04-20');

-- 9. Insertion des Alertes (Source: alerte.txt)
INSERT INTO Alerte (alerte_id, famille_id, aide_id, fichier_id, date_expiration, date_rappel) VALUES 
(1, 1, 1, 1, '2026-12-31', '2026-11-30'),
(2, 2, 2, 3, '2025-10-01', '2025-09-01'),
(3, 3, 3, 4, '2025-09-30', '2025-09-01');

-- 10. Insertion de la liaison Dossier_Fichier (Source: dossier_fichier.txt)
INSERT INTO Dossier_fichier (dossier_id, fichier_id) VALUES 
(1, 1),
(1, 2),
(2, 3),
(3, 4);

-- 11. Insertion du Suivi des Aides (Source: suivi_aide.txt)
-- Note : Conversion de '1'/'0' en TRUE/FALSE pour fichier_ajoute
INSERT INTO suivi_aide (aide_id, famille_id, alerte_id, fichier_ajoute, statut) VALUES 
(1, 1, 1, TRUE, 'EN_COURS'),
(2, 1, 2, FALSE, 'EN_COURS'),
(3, 2, 3, TRUE, 'TERMINE');

-- 12. Mise à jour des séquences (IMPORTANT)
-- Comme nous avons forcé les ID (ex: 1, 2, 3), PostgreSQL ne met pas à jour automatiquement
-- le compteur interne (SERIAL). Il faut le faire manuellement pour que les prochains INSERT sans ID fonctionnent.
SELECT setval('famille_famille_id_seq', (SELECT MAX(famille_id) FROM famille));
SELECT setval('utilisateur_utilisateur_id_seq', (SELECT MAX(utilisateur_id) FROM utilisateur));
SELECT setval('budget_budget_id_seq', (SELECT MAX(budget_id) FROM budget));
SELECT setval('dossier_dossier_id_seq', (SELECT MAX(dossier_id) FROM dossier));
SELECT setval('fichier_fichier_id_seq', (SELECT MAX(fichier_id) FROM fichier));
SELECT setval('aide_aide_id_seq', (SELECT MAX(aide_id) FROM aide));
SELECT setval('depense_depense_id_seq', (SELECT MAX(depense_id) FROM depense));
SELECT setval('alerte_alerte_id_seq', (SELECT MAX(alerte_id) FROM Alerte));

SELECT setval(pg_get_serial_sequence('projet', 'projet_id'), COALESCE((SELECT MAX(projet_id) FROM projet), 1), true);
