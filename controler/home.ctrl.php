<?php
session_start();
require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/AideDAO.php');

// Mode Test (Connexion automatique si non connecté)
if (!isset($_SESSION['utilisateur_id'])) {
    $_SESSION['utilisateur_id'] = 1;
    $_SESSION['famille_id'] = 1; 
    $_SESSION['prenom'] = "Testeur";
}

$view = new View();
$aideDao = new AideDAO();
$familleId = $_SESSION['famille_id'];

$mesAlertes = $aideDao->getAlertesByFamille($familleId);

$view->assign('mesAlertes', $mesAlertes);
$view->assign('prenom', $_SESSION['prenom']);

$view->display('home.view.php');
?>