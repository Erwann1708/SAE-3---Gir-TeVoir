<?php


require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/../model/AideDAO.php');
require_once(__DIR__ . '/helper.php'); 

try {
    print("=== TEST AIDE DAO (Nouveau Workflow) ===\n");

    $dal = DAL::get();
    $dao = new AideDAO();

    // --- Initialisation ---
    print("1. Initialisation de la Famille Test : ");
    $dal->prepare("INSERT INTO famille (famille_id, nom, code_invitation) VALUES (99, 'Famille Test DAO', 9999) ON CONFLICT (famille_id) DO NOTHING")->execute();
    $familleIdTest = 99;
    OK();

    $nomAideTest = "Aide Test Workflow " . uniqid(); 

    // --- Test AJOUT (Statut A_DEMANDER) ---
    print("2. Test ajout aide (Doit être A_DEMANDER) : ");
    
    if (!$dao->suivreAide($nomAideTest, $familleIdTest)) {
        throw new Exception("Erreur lors de la création de l'aide.");
    }

    // Vérification
    $liste = $dao->getAidesSuivies($familleIdTest);
    $monAide = null;
    foreach ($liste as $a) {
        if ($a['nom'] === $nomAideTest) {
            $monAide = $a;
            break;
        }
    }

    if (!$monAide) throw new Exception("Aide introuvable après création.");
    
    if ($monAide['statut'] !== 'A_DEMANDER') {
        throw new Exception("Mauvais statut initial. Attendu : 'A_DEMANDER', Reçu : '{$monAide['statut']}'");
    }
    OK();

    $aideId = $monAide['aide_id']; // On garde l'ID pour la suite


    // ---  Test MISE A JOUR STATUT ---
    print("3. Test changement statut (Vers EN_ATTENTE puis RECU) : ");
    
    // Passage en EN_ATTENTE
    $dao->updateStatut($aideId, $familleIdTest, 'EN_ATTENTE');
    
    // Vérif
    $check = $dao->getAidesSuivies($familleIdTest)[0]; // (On simplifie car on sait qu'elle est en haut du tri)
    if ($check['statut'] !== 'EN_ATTENTE') throw new Exception("Echec update vers EN_ATTENTE.");

    // Passage en RECU
    $dao->updateStatut($aideId, $familleIdTest, 'RECU');
    
    // Vérif
    $check2 = $dao->getAidesSuivies($familleIdTest)[0];
    if ($check2['statut'] !== 'RECU') throw new Exception("Echec update vers RECU.");
    OK();


    // --- Test CREATION RAPPEL ---
    print("4. Test création rappel (Renouvellement) : ");
    
    // On simule une date de rappel pour dans 1 an
    $dateRappel = date('Y-m-d', strtotime('+1 year'));
    
    if (!$dao->createRappel($aideId, $familleIdTest, $dateRappel)) {
        throw new Exception("Echec de la création du rappel.");
    }
    
    // Vérif en base
    $rappelInfo = $dao->getRappel($aideId, $familleIdTest);
    if (!$rappelInfo) throw new Exception("Rappel introuvable en base.");
    if ($rappelInfo['date_rappel'] !== $dateRappel) throw new Exception("Date du rappel incorrecte.");
    OK();


    // ---  Test SUPPRESSION ---
    print("5. Test suppression complète : ");
    
    if (!$dao->deleteAide($aideId, $familleIdTest)) {
        throw new Exception("Echec de la suppression.");
    }
    
    // Vérif qu'elle n'est plus là
    $listeFinale = $dao->getAidesSuivies($familleIdTest);
    foreach ($listeFinale as $a) {
        if ($a['aide_id'] == $aideId) throw new Exception("L'aide existe toujours après suppression !");
    }
    OK();

    print("\n--- TOUS LES TESTS SONT PASSÉS ! ---\n");

} catch (Exception $e) {
    if (function_exists('FAILED')) FAILED();
    echo "\nERREUR : " . $e->getMessage() . "\n";
}
?>