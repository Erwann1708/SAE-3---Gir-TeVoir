<?php
session_start();
require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/AideDAO.php');

// ============================================================
// MODE TEST "EN DUR"
// ============================================================
if (!isset($_SESSION['utilisateur_id'])) {
    $_SESSION['utilisateur_id'] = 1;
    $_SESSION['famille_id'] = 1; 
    $_SESSION['prenom'] = "Testeur";
}
// ============================================================

$view = new View();
$aideDao = new AideDAO();

$familleId = $_SESSION['famille_id']; 

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';

switch ($action) {

    // --- AJOUT VIA SIMULATEUR ---
    case 'add_aide':
        $nomAide = $_POST['nom_aide'] ?? '';
        if (!empty($nomAide)) {
            $success = $aideDao->suivreAide($nomAide, $familleId);
            echo $success ? "success" : "error_db"; 
        } else {
            echo "error_empty";
        }
        exit(); 

    // --- UPLOAD FICHIER ---
    case 'upload_file':
        $aideId = $_POST['aide_id'];
        
        if (isset($_FILES['document']) && $_FILES['document']['error'] === 0) {
            $nomOrigine = $_FILES['document']['name'];
            $tmpName = $_FILES['document']['tmp_name'];
            $extension = pathinfo($nomOrigine, PATHINFO_EXTENSION);
            
            $baseDir = __DIR__ . '/../view/uploads/';
            $subDir  = $familleId . '/'; 
            $targetDir = $baseDir . $subDir;

            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            
            $uniqueName = uniqid() . '.' . $extension;
            $nomStocke = $subDir . $uniqueName;
            
            if (move_uploaded_file($tmpName, $targetDir . $uniqueName)) {
                $aideDao->ajouterFichier($aideId, $nomOrigine, $nomStocke);
            }
        }
        header('Location: aides.ctrl.php');
        exit();

    // --- TÉLÉCHARGEMENT ---
    case 'download_file':
        $fichierId = $_GET['id'];
        $fichier = $aideDao->getFichierById($fichierId);
        
        if ($fichier) {
            $chemin = __DIR__ . '/../view/uploads/' . $fichier['nom_stocke'];
            if (file_exists($chemin)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . basename($fichier['nom_origine']) . '"');
                header('Content-Length: ' . filesize($chemin));
                readfile($chemin);
                exit();
            }
        }
        die("Fichier introuvable sur le serveur.");

    // --- MISE À JOUR STATUT ---
    case 'update_statut':
        $aideId = $_POST['aide_id'];
        $statut = $_POST['statut'];
        $aideDao->updateStatut($aideId, $familleId, $statut);
        header('Location: aides.ctrl.php');
        exit();

    // --- CRÉATION RAPPEL (Renouvellement) ---
    case 'create_rappel':
        $aideId = $_POST['aide_id'];
        $frequence = $_POST['frequence'];
        $dateDebut = $_POST['date_acceptation'];

        if ($dateDebut && $aideId) {
            if ($frequence === 'mensuel') {
                $dateRappel = date('Y-m-d', strtotime("$dateDebut +1 month -7 days"));
            } else {
                $dateRappel = date('Y-m-d', strtotime("$dateDebut +1 year -1 month"));
            }
            $aideDao->createRappel($aideId, $familleId, $dateRappel);
        }
        header('Location: aides.ctrl.php');
        exit();

    // --- VALIDER RENOUVELLEMENT ---
    case 'validate_renewal':
        $aideId = $_POST['aide_id'];
        $aideDao->deleteRappel($aideId, $familleId);
        header('Location: aides.ctrl.php');
        exit();

    // --- SUPPRESSION  ---
    case 'delete_aide':
        $aideId = $_POST['aide_id'];
        $aideDao->deleteAide($aideId, $familleId);
        header('Location: aides.ctrl.php');
        exit();

    // --- LISTE PAR DÉFAUT ---
    default:
        $mesAides = $aideDao->getAidesSuivies($familleId);
        
        foreach ($mesAides as &$aide) {
            $aide['fichiers'] = $aideDao->getFichiers($aide['aide_id']);
            $aide['rappel_info'] = $aideDao->getRappel($aide['aide_id'], $familleId);
        }
        
        $view->assign('mesAides', $mesAides);
        $view->display('aides.view.php');
        break;
}