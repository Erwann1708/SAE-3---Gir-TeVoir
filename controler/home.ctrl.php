<?php
session_start();
require_once(__DIR__ . '/../framework/view.class.php');
require_once(__DIR__ . '/../model/AideDAO.php');
require_once(__DIR__ . '/../model/FDAO.php'); 

//SÉCURITÉ : On vérifie 'user_id'
if (!isset($_SESSION['user_id'])) {
    //Si pas connecté, on renvoie au login
    header("Location: login.ctrl.php");
    exit();
}

$view = new View();
$aideDao = new AideDAO();
$familleDao = new FamilleDAO();

//Récupération des données de session 
$userId = $_SESSION['user_id'];
$familleId = $_SESSION['famille_id'] ?? null;
$prenom = $_SESSION['user_prenom'] ?? 'Utilisateur';

// Si jamais on arrive ici sans famille (cas rare), on redirige vers le choix
if (!$familleId) {
    header("Location: choixFamille.ctrl.php");
    exit();
}

//Récupérer les alertes
$mesAlertes = $aideDao->getAlertesByFamille($familleId);

// Recherche de l'aidé dans la famille
$membres = $familleDao->getMembres($familleId);
$leAide = null;

foreach ($membres as $membre) {
    if ($membre['role'] === 'AIDE') {
        $leAide = $membre; 
        break; 
    }
}

//Envoi des données à la vue
$view->assign('mesAlertes', $mesAlertes);
$view->assign('prenom', $prenom);
$view->assign('famille_nom', $_SESSION['famille_nom'] ?? '');
$view->assign('role_famille', $_SESSION['role_famille'] ?? 'AUTRE');
$view->assign('leAide', $leAide); // Infos de l'aidé (ou null si pas encore inscrit)

$view->display('home.view.php');
?>