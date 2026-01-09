<?php
session_start();

include_once(__DIR__."/../framework/view.class.php");
include_once(__DIR__."/../model/aideDAO.php");
include_once(__DIR__."/../model/SuiviAideDAO.php");

$familleId = 1; 
$dao = new AideDAO();
$suiviDao = new SuiviAideDAO();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    $action = $_POST['action'];
    $aideId = $_POST['aide_id'] ?? null;

    if ($action === 'add_aide' && isset($_POST['nom_aide'])) {
        $dao->suivreAide($_POST['nom_aide'], $familleId);
        if (isset($_POST['is_ajax']) && $_POST['is_ajax'] === '1') { echo "success"; exit; }
    }
    elseif ($action === 'delete_aide' && $aideId) {
        $suiviDao->supprimerSuivi($aideId, $familleId);
    }
    elseif ($action === 'update_statut' && $aideId) {
        $suiviDao->updateStatut($aideId, $familleId, $_POST['statut']);
    }
    elseif ($action === 'create_rappel' && $aideId) {
        $suiviDao->creerRappel($aideId, $familleId, $_POST['date_acceptation'], $_POST['frequence']);
    }
    // Valider le renouvellement
    elseif ($action === 'validate_renewal' && $aideId) {
        $suiviDao->validerRenouvellement($aideId, $familleId);
    }

    header("Location: aides.ctrl.php");
    exit;
}

$rawAides = $dao->getAidesSuivies($familleId);
$mesAides = [];
foreach($rawAides as $a) {
    $a['rappel_info'] = $suiviDao->getInfoRappel($a['aide_id'], $familleId);
    $mesAides[] = $a;
}

$view = new View();
$view->assign("mesAides", $mesAides);
$view->display("aides.view.php");
?>