<?php
// test/aideDAO.test.php

require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/../model/AideDAO.php');
require_once(__DIR__ . '/helper.php'); 

try {
    print("=== TEST AIDE DAO (Suivi & Gestion) ===\n");

    $dal = DAL::get();
    $dao = new AideDAO();

    // ---  Initialisation des données (Famille & Budget) ---
    print("Initialisation (Famille 1) : ");
    
    // On s'assure que la famille 1 existe pour le test
    $dal->prepare("INSERT INTO famille (famille_id, nom, code_invitation) VALUES (1, 'Famille Test', 1010) ON CONFLICT (famille_id) DO NOTHING")->execute();
    
    OK();

    $familleIdTest = 1;
    $nomAideTest = "Aide Test " . uniqid(); 

    // --- Test d'AJOUT (suivreAide) ---
    print("Test d'ajout d'une aide (suivreAide) : ");
    
    // Cette fonction doit créer le budget s'il n'existe pas, créer l'aide, et l'associer
    if (!$dao->suivreAide($nomAideTest, $familleIdTest)) {
        throw new Exception("La méthode suivreAide() a retourné false.");
    }
    OK();


    // --- Test de RÉCUPÉRATION (getAidesSuivies) ---
    print("Test de récupération de la liste : ");
    
    $liste = $dao->getAidesSuivies($familleIdTest);
    
    if (empty($liste)) {
        throw new Exception("La liste est vide après l'ajout.");
    }

    $found = false;
    $foundStatus = "";
    
    foreach ($liste as $a) {
        if ($a['nom'] === $nomAideTest) {
            $found = true;
            $foundStatus = $a['statut'];
            break;
        }
    }

    if (!$found) {
        throw new Exception("L'aide créée ($nomAideTest) est introuvable dans la liste.");
    }

    // Vérification du statut par défaut (défini à 'EN_COURS' dans le DAO)
    if ($foundStatus !== 'EN_COURS') {
        throw new Exception("Le statut initial devrait être 'EN_COURS', reçu : '$foundStatus'.");
    }
    OK();


    // --- Test ANTI-DOUBLON ---
    print("Test de prévention des doublons : ");
    
    // On essaie d'ajouter exactement la même aide pour la même famille
    $resultat = $dao->suivreAide($nomAideTest, $familleIdTest);
    
    // Le DAO est censé retourner false si l'aide existe déjà
    if ($resultat === true) {
        throw new Exception("ERREUR : Le DAO a autorisé un doublon d'aide.");
    }
    OK();

    print("\n--- Fin des tests AideDAO ---\n");

} catch (Exception $e) {
    if (function_exists('FAILED')) FAILED();
    echo "\nErreur : " . $e->getMessage() . "\n";
}
?>