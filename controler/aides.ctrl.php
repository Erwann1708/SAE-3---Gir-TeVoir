<?php
session_start();

include_once(__DIR__."/../framework/view.class.php");
include_once(__DIR__."/../model/aideDAO.php");
include_once(__DIR__."/../model/SuiviAideDAO.php");
include_once(__DIR__."/../model/FichierDAO.php");

// Simulé
$familleId = 1; 
$userId = 1; 

$dao = new AideDAO();
$suiviDao = new SuiviAideDAO();
$fichierDao = new FichierDAO();

//---Vérification du feedback---
//if(isset($_SESSION['feedback'])){ var_dump($_SESSION['feedback']); }

// --- ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['action'])) {
    
    $action = $_POST['action'] ?? $_GET['action'] ?? null;
    $aideId = $_POST['aide_id'] ?? $_GET['aide_id'] ?? null;

    // Upload
    if ($action === 'upload_file' && $aideId && isset($_FILES['document'])) {
        $file = $_FILES['document'];
        if ($file['error'] === 0) {
            $nomFichier = $file['name'];
            $contenu = base64_encode(file_get_contents($file['tmp_name']));
            $fichierDao->ajouterFichier($familleId, $userId, $aideId, $nomFichier, $contenu);
        }
    }
    
    // Download
    elseif ($action === 'download_file' && isset($_GET['id'])) {
        $fileData = $fichierDao->getFichierById($_GET['id']);
        if ($fileData) {
            $nom = $fileData['nom'];
            $contenuDecode = base64_decode($fileData['contenu']);
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($nom) . '"');
            header('Content-Length: ' . strlen($contenuDecode));
            echo $contenuDecode;
            exit;
        }
    }
    // Autres actions
    elseif ($action === 'add_aide' && isset($_POST['nom_aide'])) {
        $dao->suivreAide($_POST['nom_aide'], $familleId);
        
        $_SESSION['feedback'] = ["Aide ajoutée avec succès", "success"];

        if (isset($_POST['is_ajax']) && $_POST['is_ajax'] === '1') { echo "success"; exit; }
    }
    elseif ($action === 'delete_aide' && $aideId) {
        $suiviDao->supprimerSuivi($aideId, $familleId);

        $_SESSION['feedback'] = ['Aide supprimée avec succès', "success"];
    }
    elseif ($action === 'update_statut' && $aideId) {
        $suiviDao->updateStatut($aideId, $familleId, $_POST['statut']);
    
        $_SESSION['feedback'] = ["Statut de l'aide mise à jour avec succès", "success"];
    }
    elseif ($action === 'create_rappel' && $aideId) {
        $suiviDao->creerRappel($aideId, $familleId, $_POST['date_acceptation'], $_POST['frequence']);
        
        $_SESSION['feedback'] = ["Rappel de l'aide créé avec succès", "success"];
    }
    elseif ($action === 'validate_renewal' && $aideId) {
        $suiviDao->validerRenouvellement($aideId, $familleId);
        
        $_SESSION['feedback'] = ['Aide renouvellée avec succès', "success"];
    }
    if ($action !== 'download_file') {
        header("Location: aides.ctrl.php");
        exit;
    }
}

// --- PREPARATION VUE ---
$rawAides = $dao->getAidesSuivies($familleId);
$mesAides = [];

foreach($rawAides as $a) {
    $a['rappel_info'] = $suiviDao->getInfoRappel($a['aide_id'], $familleId);
    $a['fichiers'] = $fichierDao->getFichiersByAide($familleId, $a['aide_id']);
    $mesAides[] = $a;
}

$view = new View();
$view->assign("mesAides", $mesAides);
$view->display("aides.view.php");
?>