<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/../model/AideDAO.php'); 
require_once(__DIR__ . '/helper.php');

try {
    print("=== TEST FICHIERS (Via AideDAO sur table fichierAide) ===\n");

    $dal = DAL::get();
    $dao = new AideDAO(); 

    // --- Initialisation & Pré-requis ---
    print("Initialisation (Création d'une aide support) : ");
    
    // Création famille
    $dal->prepare("INSERT INTO famille (famille_id, nom, code_invitation) VALUES (1, 'Famille Fichier', 2020) ON CONFLICT (famille_id) DO NOTHING")->execute();
    
    $familleIdTest = 1;
    $nomAideFichier = "Aide Avec Docs " . uniqid();
    
    // On crée une aide pour y attacher des fichiers
    $dao->suivreAide($nomAideFichier, $familleIdTest);
    
    // On récupère son ID
    $aides = $dao->getAidesSuivies($familleIdTest);
    $aideId = null;
    foreach($aides as $a) {
        if ($a['nom'] === $nomAideFichier) {
            $aideId = $a['aide_id'];
            break;
        }
    }
    
    if (!$aideId) throw new Exception("Impossible de retrouver l'ID de l'aide créée.");
    OK();


    // ---  Test d'AJOUT de lien fichier (ajouterFichier) ---
    print("Test d'enregistrement d'un fichier en base : ");
    
    $nomOrigine = "facture_edf.pdf";
    $nomStocke = $familleIdTest . "/unique_" . uniqid() . ".pdf"; 
    
    if (!$dao->ajouterFichier($aideId, $nomOrigine, $nomStocke)) {
        throw new Exception("La méthode ajouterFichier() a échoué.");
    }
    OK();


    // --- Test de LISTE des fichiers (getFichiers) ---
    print("Test de récupération de la liste des fichiers : ");
    
    $fichiers = $dao->getFichiers($aideId);
    
    if (empty($fichiers)) {
        throw new Exception("La liste des fichiers est vide.");
    }

    $fichierTrouve = null;
    foreach ($fichiers as $f) {
        // On vérifie que notre fichier est bien dedans
        if ($f['nom_origine'] === $nomOrigine && $f['nom_stocke'] === $nomStocke) {
            $fichierTrouve = $f;
            break;
        }
    }

    if (!$fichierTrouve) {
        throw new Exception("Le fichier ajouté n'est pas présent dans la liste récupérée.");
    }
    OK();


    // ---  Test de RÉCUPÉRATION par ID (getFichierById) ---
    print("Test de récupération d'un fichier par son ID : ");
    
    $idRecup = $fichierTrouve['fichier_id'];
    $fichierUniq = $dao->getFichierById($idRecup);

    if (!$fichierUniq) {
        throw new Exception("Impossible de récupérer le fichier avec l'ID $idRecup.");
    }

    if ($fichierUniq['nom_stocke'] !== $nomStocke) {
        throw new Exception("Le chemin stocké ne correspond pas.");
    }
    OK();

    print("\n--- Fin des tests Fichiers ---\n");

} catch (Exception $e) {
    if (function_exists('FAILED')) FAILED();
    echo "\nErreur : " . $e->getMessage() . "\n";
}
?>