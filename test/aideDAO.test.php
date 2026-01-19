<?php
// test/aideDAO.test.php

require_once(__DIR__ . '/../framework/DAL.php');
require_once(__DIR__ . '/../model/AideDAO.php');
require_once(__DIR__ . '/helper.php'); 

try {
    print("=== TEST AIDE DAO (Complet + Personnalisée) ===\n");

    $dal = DAL::get();
    $dao = new AideDAO();

    // --- 1. Initialisation ---
    print("1. Initialisation de la Famille Test : ");
    $dal->prepare("INSERT INTO famille (famille_id, nom, code_invitation) VALUES (99, 'Famille Test DAO', 9999) ON CONFLICT (famille_id) DO NOTHING")->execute();
    $familleIdTest = 99;
    OK();

    $nomAideTest = "Aide Test Standard " . uniqid(); 

    // --- 2. Test AJOUT STANDARD (suivreAide) ---
    print("2. Test ajout aide standard (Doit être A_DEMANDER) : ");
    
    if ($dao->suivreAide($nomAideTest, $familleIdTest) !== 'success') {
        throw new Exception("Erreur lors de la création de l'aide standard.");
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


    // --- 3. Test MISE A JOUR STATUT ---
    print("3. Test changement statut (Vers EN_ATTENTE puis RECU) : ");
    
    // Passage en EN_ATTENTE
    $dao->updateStatut($aideId, $familleIdTest, 'EN_ATTENTE');
    
    // Vérif
    $check = $dao->getAidesSuivies($familleIdTest)[0]; 
    if ($check['statut'] !== 'EN_ATTENTE') throw new Exception("Echec update vers EN_ATTENTE.");

    // Passage en RECU
    $dao->updateStatut($aideId, $familleIdTest, 'RECU');
    
    // Vérif
    $check2 = $dao->getAidesSuivies($familleIdTest)[0];
    if ($check2['statut'] !== 'RECU') throw new Exception("Echec update vers RECU.");
    OK();


    // --- 4. Test CREATION RAPPEL ---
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


    // --- 5. Test SUPPRESSION STANDARD ---
    print("5. Test suppression aide standard : ");
    
    if (!$dao->deleteAide($aideId, $familleIdTest)) {
        throw new Exception("Echec de la suppression.");
    }
    
    // Vérif qu'elle n'est plus là
    $listeFinale = $dao->getAidesSuivies($familleIdTest);
    foreach ($listeFinale as $a) {
        if ($a['aide_id'] == $aideId) throw new Exception("L'aide existe toujours après suppression !");
    }
    OK();


    // =========================================================
    // --- 6. NOUVEAU TEST : AIDE PERSONNALISÉE ---
    // =========================================================
    print("6. Test création Aide Personnalisée (creerAidePersonnalisee) : ");

    $nomCustom = "Ma Super Aide " . uniqid();
    $descCustom = "Une description faite main.";
    $lienCustom = "https://monsite.com";
    $docsCustom = "Facture, Carte Identité";

    $resCustom = $dao->creerAidePersonnalisee($nomCustom, $descCustom, $lienCustom, $docsCustom, $familleIdTest);

    if ($resCustom !== 'success') {
        throw new Exception("Erreur création personnalisée. Retour: $resCustom");
    }

    // Vérification des données en base
    $listeCustom = $dao->getAidesSuivies($familleIdTest);
    $monAideCustom = null;
    foreach ($listeCustom as $ac) {
        if ($ac['nom'] === $nomCustom) {
            $monAideCustom = $ac;
            break;
        }
    }

    if (!$monAideCustom) throw new Exception("L'aide personnalisée n'a pas été trouvée.");
    
    // Vérification des champs spécifiques
    if ($monAideCustom['description'] !== $descCustom) throw new Exception("Description incorrecte.");
    if ($monAideCustom['lien'] !== $lienCustom) throw new Exception("Lien incorrect.");
    if ($monAideCustom['document_requis'] !== $docsCustom) throw new Exception("Documents requis incorrects.");
    
    OK();


    // --- 7. Test DOUBLON Personnalisé ---
    print("7. Test Doublon Aide Personnalisée : ");
    
    $resDoublon = $dao->creerAidePersonnalisee($nomCustom, "Autre desc", "Autre lien", "Autres docs", $familleIdTest);
    
    if ($resDoublon === 'duplicate') {
        OK();
    } else {
        throw new Exception("Le doublon n'a pas été détecté. Retour: $resDoublon");
    }


    // --- 8. Nettoyage final ---
    print("8. Nettoyage final : ");
    $dao->deleteAide($monAideCustom['aide_id'], $familleIdTest);
    OK();


    print("\n--- TOUS LES TESTS SONT PASSÉS AVEC SUCCÈS ! ---\n");

} catch (Exception $e) {
    if (function_exists('FAILED')) FAILED();
    echo "\nERREUR : " . $e->getMessage() . "\n";
}
?>