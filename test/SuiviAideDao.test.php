<?php
require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/../model/SuiviAideDAO.php');
require_once(__DIR__ . '/../model/aideDAO.php');
require_once(__DIR__ . '/helper.php');

try {
    print("=== TEST SUIVI AIDE DAO ===\n");

    $daoSuivi = new SuiviAideDAO();
    $daoAide = new AideDAO();
    $familleIdTest = 1;
    $nomAideTest = "Aide Test Lifecycle " . uniqid();

    // Création initiale (Pré-requis)
    print("Préparation (Création aide) : ");
    if (!$daoAide->suivreAide($nomAideTest, $familleIdTest)) {
        throw new Exception("Impossible de créer l'aide pour le test.");
    }
    // On récupère l'ID de l'aide qu'on vient de créer
    $liste = $daoAide->getAidesSuivies($familleIdTest);
    $aideId = $liste[0]['aide_id']; // On prend la dernière (ORDER BY DESC dans le DAO)
    OK();

    //  Test UPDATE STATUT
    print("Test updateStatut (vers TERMINE) : ");
    if (!$daoSuivi->updateStatut($aideId, $familleIdTest, 'TERMINE')) {
        throw new Exception("Echec updateStatut.");
    }
    OK();

    // Test CREATION RAPPEL
    print("Test creerRappel (Annuel) : ");
    $dateAccept = date('Y-m-d'); // Aujourd'hui
    if (!$daoSuivi->creerRappel($aideId, $familleIdTest, $dateAccept, 'annuel')) {
        throw new Exception("Echec creerRappel.");
    }
    // Vérif que l'alerte est liée
    $infos = $daoSuivi->getInfoRappel($aideId, $familleIdTest);
    if (!$infos) {
        throw new Exception("Le rappel a été créé mais n'est pas trouvé.");
    }
    OK();

    // Test SUPPRESSION
    print("Test supprimerSuivi : ");
    if (!$daoSuivi->supprimerSuivi($aideId, $familleIdTest)) {
        throw new Exception("Echec supprimerSuivi.");
    }
    
    // Vérif qu'elle n'est plus dans la liste
    $listeApres = $daoAide->getAidesSuivies($familleIdTest);
    foreach($listeApres as $a) {
        if ($a['aide_id'] == $aideId) throw new Exception("L'aide est toujours présente !");
    }
    OK();

} catch (Exception $e) {
    if (function_exists('printCol')) {
        printCol("\nErreur : " . $e->getMessage() . "\n");
    } else {
        echo "\nErreur : " . $e->getMessage() . "\n";
    }
    FAILED();
}
?>