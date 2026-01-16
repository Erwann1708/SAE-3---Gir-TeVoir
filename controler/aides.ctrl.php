<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// --- INCLUSIONS UNIQUES ET PROPRES ---
require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/AideDAO.php');     
require_once(__DIR__ . '/../model/BudgetDAO.php');
require_once(__DIR__ . '/../model/DepenseDAO.php');
require_once(__DIR__ . '/../model/Depense.class.php');

$familleId = 1; 
$dao = new AideDAO(); 

// --- TRAITEMENT DU FORMULAIRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_aide') {
    $nomAide = $_POST['nom_aide'] ?? null;
    
    if ($nomAide) {
        $dao->suivreAide($nomAide, $familleId);
    }
    
    // Si c'est le bouton Radio, on répond juste "success" et on s'arrête
    if (isset($_POST['is_ajax']) && $_POST['is_ajax'] === '1') {
        echo "success";
        exit;
    }
    
    // Sécurité : si jamais le JS plante, ça redirige quand même
    header("Location: aides.ctrl.php");
    exit;
}
// ============================================================

$view = new View();
$aideDao = new AideDAO();
$budgetDao = new BudgetDAO();
$depenseDao = new DepenseDAO();

$familleId = $_SESSION['famille_id']; 
$userId = $_SESSION['utilisateur_id'];

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';

switch ($action) {

    // --- AJOUT D'UNE AIDE ---
    case 'add_aide':
        $nomAide = $_POST['nom_aide'] ?? '';
        if (!empty($nomAide)) {
            $success = $aideDao->suivreAide($nomAide, $familleId);
            if ($success) {
                $_SESSION['feedback'] = ["Aide ajoutée avec succès", "success"];
                echo "success"; 
            } else { echo "error_db"; }
        } else { echo "error_empty"; }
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
                $_SESSION['feedback'] = ["Document ajouté avec succès", "success"];
            }
        }
        header('Location: aides.ctrl.php');
        exit();

    // --- TELECHARGEMENT ---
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

    // --- MISE A JOUR SIMPLE STATUT ---
    case 'update_statut':
        $aideId = $_POST['aide_id'];
        $statut = $_POST['statut'];
        $aideDao->updateStatut($aideId, $familleId, $statut);
        $_SESSION['feedback'] = ["Statut mis à jour", "success"];
        header('Location: aides.ctrl.php');
        exit();

    // --- VALIDATION REÇU + BUDGET + RAPPEL ---
    case 'confirm_receipt':
        $aideId = $_POST['aide_id'];
        $nomAide = $_POST['nom_aide_hidden'] ?? 'Aide';
        $dateAcceptation = $_POST['date_acceptation'];

        // 1. Statut RECU
        $aideDao->updateStatut($aideId, $familleId, 'RECU');
        $msg = "Félicitations ! Statut passé à Reçu.";

        // 2. Budget
        if (isset($_POST['add_budget']) && $_POST['add_budget'] == '1') {
            $montant = abs((float)$_POST['montant_revenu']);
            $frequence = $_POST['frequence_revenu'];
            
            $leBudget = $budgetDao->getByFamilleId($familleId);
            if (!$leBudget) {
                $budgetDao->create($familleId);
                $leBudget = $budgetDao->getByFamilleId($familleId);
            }

            // Ajout du revenu (montant négatif dans ta logique Depense)
            $titre = "Aide : " . $nomAide . " (" . $frequence . ")";
            $nouvelleDepense = new Depense($titre, -$montant, 'AIDE', -1, $dateAcceptation);
            $depenseDao->save($leBudget->getId(), $userId, $nouvelleDepense);
            
            $msg .= " + Ajouté au budget.";
        }

        // 3. Rappel
        if (isset($_POST['add_rappel']) && $_POST['add_rappel'] == '1') {
            $freqRappel = $_POST['frequence_rappel'];
            if ($freqRappel === 'mensuel') {
                $dateRappel = date('Y-m-d', strtotime("$dateAcceptation +1 month -7 days"));
            } else {
                $dateRappel = date('Y-m-d', strtotime("$dateAcceptation +1 year -1 month"));
            }
            $aideDao->createRappel($aideId, $familleId, $dateRappel);
            $msg .= " + Rappel activé.";
        }

        $_SESSION['feedback'] = [$msg, "success"];
        header('Location: aides.ctrl.php');
        exit();

    // --- RAPPEL MANUEL ---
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
            $_SESSION['feedback'] = ["Rappel activé avec succès", "success"];
        }
        header('Location: aides.ctrl.php');
        exit();

    // --- VALIDER RENOUVELLEMENT ---
    case 'validate_renewal':
        $aideId = $_POST['aide_id'];
        $aideDao->deleteRappel($aideId, $familleId);
        $_SESSION['feedback'] = ["Renouvellement validé", "success"];
        header('Location: aides.ctrl.php');
        exit();

    // --- SUPPRESSION ---
    case 'delete_aide':
        $aideId = $_POST['aide_id'];
        $aideDao->deleteAide($aideId, $familleId);
        $_SESSION['feedback'] = ["Aide supprimée", "success"];
        header('Location: aides.ctrl.php');
        exit();

    // --- LISTE ---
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
?>