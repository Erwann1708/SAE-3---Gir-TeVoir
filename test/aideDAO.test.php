<?php

// Adaptation des chemins selon l'endroit où tu places ce fichier
// (Je suppose qu'il est dans le dossier 'test' comme DepenseDao.test.php)
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/../model/aideDAO.php');
require_once(__DIR__ . '/helper.php');

try {
    print("=== TEST AIDE DAO ===\n");

    // --- 0. Initialisation ---
    print("Création de l'objet AideDAO : ");
    $dao = new AideDAO();
    OK();

    $familleIdTest = 1; 
    
    // nom unique
    $nomAideTest = "Aide Test Unit " . uniqid(); 

    // --- Test d'AJOUT (suivreAide) ---
    print("Test d'ajout d'une aide (suivreAide) : ");
    
    // On tente d'ajouter l'aide
    // Cela doit : Créer le budget (si absent) -> Créer l'aide -> Créer le lien suivi_aide
    if (!$dao->suivreAide($nomAideTest, $familleIdTest)) {
        throw new Exception("La méthode suivreAide() a retourné false (Erreur d'insertion).");
    }
    OK();


    // --- Test de RECUPERATION (getAidesSuivies) ---
    print("Test de récupération de la liste (getAidesSuivies) : ");
    
    $liste = $dao->getAidesSuivies($familleIdTest);
    
    if (empty($liste)) {
        throw new Exception("La liste retournée est vide alors qu'on vient d'ajouter une aide.");
    }

    // On cherche notre aide spécifique dans la liste retournée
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
        throw new Exception("L'aide créée ($nomAideTest) n'apparaît pas dans la liste récupérée.");
    }

    // Vérification du statut par défaut
    if ($foundStatus !== 'EN_COURS') {
        throw new Exception("Le statut devrait être 'EN_COURS', trouvé : '$foundStatus'.");
    }
    OK();


    // --- Test de GESTION DES DOUBLONS ---
    print("Test d'ajout de doublon (doit renvoyer false) : ");
    
    // On essaie d'ajouter EXACTEMENT la même aide pour la même famille
    $resultatDoublon = $dao->suivreAide($nomAideTest, $familleIdTest);
    
    // Donc ici, on S'ATTEND à ce que $resultatDoublon soit false.
    if ($resultatDoublon === true) {
        throw new Exception("ERREUR : Le DAO a accepté d'ajouter une aide qui existait déjà !");
    }
    
    // Si c'est false, c'est que le test est réussi (le doublon a été bloqué)
    OK();


    print("\n--- Fin des tests AideDAO ---\n");

} catch (Exception $e) {
    if (function_exists('printCol')) {
        printCol("\nErreur sur AideDAO : " . $e->getMessage() . "\n");
    } else {
        echo "\nErreur : " . $e->getMessage() . "\n";
    }
    FAILED();
}
?>