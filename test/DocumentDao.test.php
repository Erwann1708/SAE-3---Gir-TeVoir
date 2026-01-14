<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/../model/DocumentDAO.php');
require_once(__DIR__ . '/helper.php');

// Fonction utilitaire pour le test
function assertTrue($cond, $msg) {
    if ($cond) {
        echo "OK : $msg\n";
    } else {
        echo "ECHEC : $msg\n";
    }
}

try {
    print("=== TEST DOCUMENT DAO ===\n");

    // --- 0. PRÉPARATION DES DONNÉES ---
    // On s'assure que les parents existent pour respecter les clés étrangères SQL
    $dal = DAL::get();
    
    // Insertion de l'utilisateur 1 (parent de fichier et dossier)
    $sqlUser = "INSERT INTO utilisateur (utilisateur_id, mdp, nom, prenom, email) 
                VALUES (1, 'mdp', 'Jean', 'Dupont', 'jean@test.fr') 
                ON CONFLICT (utilisateur_id) DO NOTHING";
    $dal->prepare($sqlUser)->execute();

    // Insertion de la famille 1 (parent de fichier et dossier)
    $sqlFam = "INSERT INTO famille (famille_id, name) 
               VALUES (1, 'Famille Test') 
               ON CONFLICT (famille_id) DO NOTHING";
    $dal->prepare($sqlFam)->execute();

    // Insertion du dossier 1 (parent de Dossier_fichier)
    $sqlDos = "INSERT INTO dossier (dossier_id, famille_id, utilisateur_id, nom) 
               VALUES (1, 1, 1, 'Dossier Test') 
               ON CONFLICT (dossier_id) DO NOTHING";
    $dal->prepare($sqlDos)->execute();

    // --- 1. INITIALISATION DU DAO ---
    print("Création de l'objet DocumentDAO : ");
    $dao = new DocumentDAO();
    OK();

    $familleIdTest = 1;
    $nomFichierTest = "Rapport_" . uniqid() . ".pdf";

    // --- 2. TEST DE RÉCUPÉRATION ---
    print("Test de récupération des documents : ");
    $docs = $dao->getDocumentsFamille($familleIdTest);
    assertTrue(is_array($docs), "Le résultat est bien un tableau");
    OK();

    // --- 3. TEST D'AJOUT ---
    print("Test d'ajout de fichier dans un dossier : ");
    // On utilise les IDs 1 créés juste au-dessus
    $success = $dao->saveFichierInDossier($nomFichierTest, 1, 1, 1);
    
    if (!$success) {
        throw new Exception("L'ajout a échoué malgré la présence des données de base.");
    }
    OK();

    print("\n--- Fin des tests DocumentDAO ---\n");

} catch (Exception $e) {
    echo "\nErreur : " . $e->getMessage() . "\n";
    FAILED();
}