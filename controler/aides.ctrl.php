<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/AideDAO.php');     
require_once(__DIR__ . '/../model/BudgetDAO.php');
require_once(__DIR__ . '/../model/DepenseDAO.php');
require_once(__DIR__ . '/../model/Depense.class.php');

// --- 1. VÉRIFICATION DE LA CONNEXION ---
if (!isset($_SESSION['user_id'])) {
    header('Location: login.ctrl.php');
    exit();
}

// --- 2. VÉRIFICATION DE LA FAMILLE ---
// Si l'utilisateur est connecté mais n'a pas de famille sélectionnée, 
// on l'envoie choisir sa famille (sinon la page Aides va planter).
if (!isset($_SESSION['famille_id'])) {
    header('Location: choixFamille.ctrl.php'); // Ou createaccount si c'est la suite logique
    exit();
}

//appel des daos

$view = new View();
$aideDao = new AideDAO();
$budgetDao = new BudgetDAO();
$depenseDao = new DepenseDAO();

// --- CORRECTION DES VARIABLES ICI AUSSI ---
$familleId = $_SESSION['famille_id']; 
$userId = $_SESSION['user_id']; // C'était 'utilisateur_id' avant

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';

switch ($action) {

    // --- AJOUT VIA SIMULATEUR ---
    case 'add_aide':
        $nomAide = $_POST['nom_aide'] ?? '';
        
        if (!empty($nomAide)) {
            $result = $aideDao->suivreAide($nomAide, $familleId);
            echo $result; 
        } else {
            echo "error_empty";
        }
        exit(); 

    // --- UPLOAD FICHIER ---
    //création du dossier à la base du site pour séparer les fichiers des users par famille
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

    // --- SUPPRESSION DOCUMENT ---
    //permet la suppréssion du fichier dans le dossier du site et en bd 
    case 'delete_file':
        $fichierId = $_POST['fichier_id'];
        $fichier = $aideDao->getFichierById($fichierId);
        
        if ($fichier) {
            $chemin = __DIR__ . '/../view/uploads/' . $fichier['nom_stocke'];
            if (file_exists($chemin)) { unlink($chemin); }
            $aideDao->supprimerFichier($fichierId);
            $_SESSION['feedback'] = ["Document supprimé", "success"];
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
        die("Fichier introuvable.");

    // --- MISE A JOUR STATUT ---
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

        $aideDao->updateStatut($aideId, $familleId, 'RECU');
        $msg = "Félicitations ! Statut passé à Reçu.";

        // Budget
        if (isset($_POST['add_budget']) && $_POST['add_budget'] == '1') {
            $montant = abs((float)$_POST['montant_revenu']);
            $frequence = $_POST['frequence_revenu'];
            
            $leBudget = $budgetDao->getByFamilleId($familleId);
            if (!$leBudget) {
                $budgetDao->create($familleId);
                $leBudget = $budgetDao->getByFamilleId($familleId);
            }
            $titre = "Aide : " . $nomAide . " (" . $frequence . ")";
            $nouvelleDepense = new Depense($titre, -$montant, 'AIDE', -1, $dateAcceptation);
            $depenseDao->save($leBudget->getId(), $userId, $nouvelleDepense);
            $msg .= " + Ajouté au budget.";
        }

        // Rappel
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

    // --- CRÉATION MANUELLE D'AIDE ---
    case 'create_custom':
        $nom = $_POST['nom_aide'];
        $desc = $_POST['description'] ?? '';
        $lien = $_POST['lien'] ?? '';
        $docs = $_POST['documents'] ?? '';

        if (!empty($nom)) {
            //permet la création d'une aide personnalisée pour pouvoir suivre une aide ou autre chose
            $result = $aideDao->creerAidePersonnalisee($nom, $desc, $lien, $docs, $familleId);
            
            if ($result === 'success') {
                $_SESSION['feedback'] = ["Aide personnalisée créée avec succès", "success"];
            } elseif ($result === 'duplicate') {
                $_SESSION['feedback'] = ["Cette aide est déjà dans votre liste", "warning"];
            } else {
                $_SESSION['feedback'] = ["Erreur lors de la création", "error"];
            }
        } else {
            $_SESSION['feedback'] = ["Le nom de l'aide est obligatoire", "error"];
        }
        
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
            $_SESSION['feedback'] = ["Rappel activé", "success"];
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

    // --- SUPPRESSION AIDE ---
    case 'delete_aide':
        $aideId = $_POST['aide_id'];
        $aideDao->deleteAide($aideId, $familleId);
        $_SESSION['feedback'] = ["Aide supprimée", "success"];
        header('Location: aides.ctrl.php');
        exit();

    // --- LISTE (Défaut) ---
    default:
        $mesAides = $aideDao->getAidesSuivies($familleId);
        foreach ($mesAides as &$aide) {
            $aide['fichiers'] = $aideDao->getFichiers($aide['aide_id']);
            $aide['rappel_info'] = $aideDao->getRappel($aide['aide_id'], $familleId);
        }
        $view->assign('mesAides', $mesAides);
        $view->display('aides.view.php');
        break;

    // --- VISUALISATION ---
    //cherche le lien et l'affiche
    case 'view_file':
        $fichierId = $_GET['id'];
        $fichier = $aideDao->getFichierById($fichierId);
        
        if ($fichier) {
            $chemin = __DIR__ . '/../view/uploads/' . $fichier['nom_stocke'];
            if (file_exists($chemin)) {
                $ext = strtolower(pathinfo($chemin, PATHINFO_EXTENSION));
                $mimeType = 'application/octet-stream'; 
                
                if ($ext === 'pdf') $mimeType = 'application/pdf';
                if ($ext === 'jpg' || $ext === 'jpeg') $mimeType = 'image/jpeg';
                if ($ext === 'png') $mimeType = 'image/png';

                header('Content-Type: ' . $mimeType);
                header('Content-Disposition: inline; filename="' . basename($fichier['nom_origine']) . '"');
                header('Content-Length: ' . filesize($chemin));
                readfile($chemin);
                exit();
            }
        }
        die("Fichier introuvable.");
}
?>